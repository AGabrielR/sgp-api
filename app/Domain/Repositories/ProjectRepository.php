<?php

namespace App\Domain\Repositories;

use App\Models\Evaluation;
use App\Models\Project;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ProjectRepository extends RepositoryAbstract
{
    protected $model = Project::class;

    public function existsProjectByCodeAndEvent(string $projectCode, string $eventUuid): ?bool
    {
        return $this->createModel()
            ->where('project_code', $projectCode)
            ->where('event_uuid', $eventUuid)
            ->exists();
    }

    public function findProjectByCodeUuidAndEvent(string $code, string $projectUuid, string $eventUuid): ?Project
    {
        return $this->createModel()
            ->where('project_code', $code)
            ->where('uuid', $projectUuid)
            ->where('event_uuid', $eventUuid)
            ->first();
    }

    public function findProjectByUuidAndEvent(string $projectUuid, string $eventUuid): ?Project
    {
        return $this->createModel()
            ->where('uuid', $projectUuid)
            ->where('event_uuid', $eventUuid)
            ->first();
    }

    public function increaseAverage(float $average, string $projectUuid, string $eventUuid): void
    {
        $project = DB::table('projects')
            ->where([
                'uuid'       => $projectUuid,
                'event_uuid' => $eventUuid,
            ])
            ->first();

        $oldScore = $project->average_score * $project->evaluations_quantity;

        $newAverage = ($oldScore + $average) / ($project->evaluations_quantity + 1);

        $this->createModel()
            ->where([
                'uuid'       => $projectUuid,
                'event_uuid' => $eventUuid,
            ])
            ->update([
                'average_score'        => $newAverage,
                'evaluations_quantity' => $project->evaluations_quantity + 1,
            ]);
    }

    public function decreaseAverage(float $average, string $projectUuid, string $eventUuid): void
    {
        $project = DB::table('projects')
            ->where([
                'uuid'       => $projectUuid,
                'event_uuid' => $eventUuid,
            ])
            ->first();

        $oldScore = $project->average_score * $project->evaluations_quantity;

        $newAverage = 0;

        if ($project->evaluations_quantity - 1 != 0) {
            $newAverage = ($oldScore - $average) / ($project->evaluations_quantity - 1);
        }

        $this->createModel()
            ->where([
                'uuid'       => $projectUuid,
                'event_uuid' => $eventUuid,
            ])
            ->update([
                'average_score'        => $newAverage,
                'evaluations_quantity' => $project->evaluations_quantity - 1,
            ]);
    }

    public function listForEvaluator(string $userUuid, array $knowledgeAreas, string $eventUuid): Collection
    {
        return $this->createModel()
            ->select([
                'projects.uuid as project_uuid',
                'title',
            ])
            ->whereIn('knowledge_area_id', $knowledgeAreas)
            ->whereRelation('event', 'uuid', $eventUuid)
            ->leftJoin('evaluations', 'evaluations.project_uuid', 'projects.uuid')
            ->whereNotExists(
                Evaluation::query()
                    ->select(DB::raw(1))
                    ->where([
                        'created_by'   => $userUuid,
                        'project_uuid' => DB::raw('projects.uuid'),
                    ])
                    ->groupBy('project_uuid'),
            )
            ->whereNotExists(
                DB::table('projects as p')
                    ->select(DB::raw(1))
                    ->where(function ($query) use ($userUuid) {
                        return $query->where('advisor_professor_uuid', $userUuid)
                            ->orWhere('co_advisor_professor_uuid', $userUuid);
                    })
                    ->where([
                        'knowledge_area_id' => DB::raw('projects.knowledge_area_id')
                    ]),
            )
            ->groupBy('projects.uuid')
            ->orderBy('evaluations_quantity', 'ASC')
            ->limit(5)
            ->get();
    }

    public function listForAdmins(string $eventUuid): Builder
    {
        return $this->createModel()
            ->select([
                'projects.*',
                'project_categories.description as category_description',
                'project_teaching_level.description as teaching_level_description',
                'knowledge_areas.description as knowledge_area_description',
            ])
            ->join('project_categories', 'projects.project_category_id', 'project_categories.id')
            ->join('project_teaching_level', 'projects.project_teaching_level_id', 'project_teaching_level.id')
            ->join('knowledge_areas', 'projects.knowledge_area_id', 'knowledge_areas.id')
            ->whereRelation('event', 'uuid', $eventUuid)
            ->orderBy('evaluations_quantity', 'DESC');
    }

    public function show(string $projectUuid, string $eventUuid, bool $isAdmin = false): Builder
    {
        $builder = $this->createModel()
            ->select([
                'projects.*',
                'project_categories.description as category_description',
                'project_teaching_level.description as teaching_level_description',
                'knowledge_areas.description as knowledge_area_description',
            ])
            ->join('project_categories', 'projects.project_category_id', 'project_categories.id')
            ->join('project_teaching_level', 'projects.project_teaching_level_id', 'project_teaching_level.id')
            ->join('knowledge_areas', 'projects.knowledge_area_id', 'knowledge_areas.id')
            ->whereRelation('event', 'uuid', $eventUuid)
            ->where('projects.uuid', $projectUuid);

        if ($isAdmin) {
            $builder = $builder->with([
                'advisorProfessor',
                'coAdvisorProfessor',
                'evaluations',
                'evaluations.userCreated',
                'evaluations.subCriterion',
                'evaluations.subCriterion.criterion',
            ]);
        }

        return $builder;
    }
}