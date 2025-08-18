<?php

namespace App\Domain\Repositories;

use App\Domain\Enum\EvaluationSubCriterionEnum;
use App\Models\Criterion;
use App\Models\Evaluation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;

class EvaluationRepository extends RepositoryAbstract
{
    protected $model = Evaluation::class;

    public function verifyUserEvaluatedProject(string $userUuid, string $projectUuid): bool
    {
        return $this->createModel()
            ->where([
                'created_by'   => $userUuid,
                'project_uuid' => $projectUuid,
            ])
            ->groupBy('project_uuid')
            ->exists();
    }

    public function listEvaluations(string $userUuid)
    {
        return Criterion::select([
            'criteria.*',
        ])
            ->with(['subCriteria.evaluations'])
            ->whereRelation('subCriteria.evaluations.userCreated', 'uuid', $userUuid)
            ->get();
    }

    public function findEvaluationStatus(string $userUuid, string $projectUuid): ?bool
    {
        return $this->createModel()
            ->select([
                'active',
            ])
            ->groupBy([
                'created_by',
                'project_uuid',
            ])
            ->where([
                'created_by'   => $userUuid,
                'project_uuid' => $projectUuid,
            ])
            ->first()?->active;
    }

    public function changeEvaluationStatus(string $userUuid, string $projectUuid, bool $oldStatus): bool
    {
        $this->createModel()
            ->where([
                'created_by'   => $userUuid,
                'project_uuid' => $projectUuid,
            ])
            ->update([
                'active' => !$oldStatus,
            ]);

        return $this->findEvaluationStatus($userUuid, $projectUuid);
    }

    public function getAverageByUser(string $userUuid, string $projectUuid): float
    {
        return $this->createModel()
            ->select([
                DB::raw('AVG(`score`) as average'),
            ])
            ->groupBy([
                'project_uuid',
                'created_by',
                'criterion_id',
            ])
            ->whereRelation('subCriterion', 'required', true)
            ->where([
                'created_by'   => $userUuid,
                'project_uuid' => $projectUuid,
            ])
            ->pluck('average')
            ->avg();
    }

    public function getBuilderAverageBySubCriterion(int|EvaluationSubCriterionEnum $subCriterionId, string $projectUuid = ''): Builder
    {
        if ($subCriterionId instanceof EvaluationSubCriterionEnum) {
            $subCriterionId = $subCriterionId->value;
        }

        if (!$projectUuid) {
            $projectUuid = DB::raw('projects.uuid');
        }

        return $this->createModel()
            ->select([
                DB::raw('AVG(`score`) as average'),
            ])
            ->groupBy([
                'project_uuid',
                'sub_criterion_id',
            ])
            ->whereRelation('subCriterion', 'id', $subCriterionId)
            ->where([
                'project_uuid' => $projectUuid,
                'active'       => true,
            ])
            ->limit(1);
    }

    public function listEvaluatorsToExport(string $eventUuid): ?Collection
    {
        return $this->createModel()
            ->setTable('users')
            ->select([
                'users.name as name',
                'users.email as email',
                'users.document as cpf',
                DB::raw("GROUP_CONCAT(DISTINCT(p.title) SEPARATOR ';') as projects_evaluated"),
                'users.contact as telephone',
            ])
            ->join('evaluations as e', 'users.uuid', 'e.created_by')
            ->join('projects  as p', 'e.project_uuid', 'p.uuid')
            ->join('events', function ($query) use ($eventUuid) {
                $query->on('events.uuid', 'p.event_uuid')
                    ->where('events.uuid', $eventUuid);
            })
            ->groupBy([
                'e.created_by',
            ])
            ->get();
    }

    public function changeUserApprove(string $userUuid, bool $approvedChange = true, bool $isApproved = false): void
    {
        /** @var ProjectRepository $projectRepository */
        $projectRepository = app(ProjectRepository::class);
        $projectsEvaluated = $this->createModel()
            ->where('created_by', $userUuid)
            ->groupBy([
                'created_by',
                'project_uuid',
            ])
            ->get();

        foreach ($projectsEvaluated as $evaluation) {
            $average = $this->getAverageByUser($userUuid, $evaluation->project_uuid);
            if ($approvedChange) {
                if ($isApproved) {
                    $projectRepository->increaseAverage($average, $evaluation->project_uuid, $evaluation->project->event->uuid);
                } else {
                    $projectRepository->decreaseAverage($average, $evaluation->project_uuid, $evaluation->project->event->uuid);
                }
            }
        }

        $session                = json_decode(Redis::connection('user-session')->get($userUuid), true);
        $session['is_approved'] = $isApproved;
        Redis::connection('user-session')->set($userUuid,
            json_encode($session),
        );

        if ($approvedChange) {
            $this->createModel()
                ->where('created_by', $userUuid)
                ->update([
                    'active' => $isApproved,
                ]);
        }
    }
}