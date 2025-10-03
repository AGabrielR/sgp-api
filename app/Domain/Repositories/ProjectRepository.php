<?php

namespace App\Domain\Repositories;

use App\Domain\Enum\EvaluationSubCriterionEnum;
use App\Domain\Enum\KnowledgeAreasEnum;
use App\Domain\Enum\ProjectTeachingLevelEnum;
use App\Models\Evaluation;
use App\Models\Event;
use App\Models\Project;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class ProjectRepository extends RepositoryAbstract
{
    public function __construct(
        private EvaluationRepository $evaluationRepository,
    ) {}

    protected $model = Project::class;

    public function existsProjectByCodeAndEvent(string $projectCode, string $eventUuid): ?bool
    {
        return $this->createModel()
            ->where('project_code', $projectCode)
            ->where('event_uuid', $eventUuid)
            ->exists();
    }

    public function existsProjectByTitleAndEvent(string $projectTitle, string $eventUuid): ?bool
    {
        return $this->createModel()
            ->where('title', $projectTitle)
            ->where('event_uuid', $eventUuid)
            ->exists();
    }

    public function findProjectByTitleAndEvent(string $projectTitle, string $eventUuid): ?Project
    {
        return $this->createModel()
            ->where('title', $projectTitle)
            ->where('event_uuid', $eventUuid)
            ->first();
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

    public function listForEvaluator(string $userUuid, array $knowledgeAreas, string $eventUuid, ?string $projectUuid = ''): Collection
    {
        $baseProjects = $this->createModel()
            ->select([
                'projects.uuid as project_uuid',
                'projects.location',
                'projects.title',
                'projects.evaluations_quantity',
            ])
            ->whereIn('projects.knowledge_area_id', $knowledgeAreas)
            ->whereRelation('event', 'uuid', $eventUuid)
            ->join('event_knowledge_areas', function ($join) {
                $join->on('projects.event_uuid', '=', 'event_knowledge_areas.event_uuid')
                    ->where('projects.knowledge_area_id', '=', DB::raw('event_knowledge_areas.knowledge_area_id'));
            })
            ->leftJoin('evaluations', 'evaluations.project_uuid', '=', 'projects.uuid')
            ->whereNotExists(
                Evaluation::query()
                    ->select(DB::raw(1))
                    ->where('created_by', $userUuid)
                    ->whereColumn('project_uuid', 'projects.uuid')
            )
            ->whereNotExists(
                DB::table('projects as p')
                    ->select(DB::raw(1))
                    ->where(function ($query) use ($userUuid, $eventUuid) {
                        $query->where('advisor_professor_uuid', $userUuid)
                            ->orWhere('co_advisor_professor_uuid', $userUuid);
                    })
                    ->whereColumn('knowledge_area_id', 'projects.knowledge_area_id')
                    ->where('event_uuid', $eventUuid)
            )
            ->whereColumn('projects.evaluations_quantity', '<', 'event_knowledge_areas.minimum_evaluations');

        if (empty($projectUuid) == false) {
            return $baseProjects->where('projects.uuid', $projectUuid)->get();
        }

        $baseProjects = $baseProjects
            ->whereNotIn('projects.uuid', function ($query) {
                $query->select('project_uuid')->from('user_evaluation_started');
            })
            ->get();

        $grouped = $baseProjects->groupBy('evaluations_quantity');

        $results = new Collection();
        $i = 0;

        while ($results->count() < 5 && $grouped->isNotEmpty()) {
            if (!empty($grouped[$i])) {
                $shuffled = $grouped[$i]->shuffle();
                foreach ($shuffled as $project) {
                    if ($results->count() < 5) {
                        $results->push($project);
                    } else {
                        break;
                    }
                }
            }
            $i++;
        }

        return $results->take(5);
    }

    public function listForAdmins(?string $eventUuid = null): Builder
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
            ->orderBy('evaluations_quantity', 'DESC')
            ->orderBy(DB::raw('length(project_code)'), 'ASC')
            ->orderBy('project_code', 'ASC');

        if ($eventUuid) {
            $builder->whereRelation('event', 'uuid', $eventUuid);
        }

        return $builder;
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

    public function getBestProjectsByTeachingLevelAndKnowledgeArea(int|ProjectTeachingLevelEnum $teachingLevel, string $eventUuid, int|KnowledgeAreasEnum $knowledgeArea): Collection
    {
        if ($teachingLevel instanceof ProjectTeachingLevelEnum) {
            $teachingLevel = $teachingLevel->value;
        }

        return $this->getBestProjectsByTeachingLevel($teachingLevel, $eventUuid)
            ->where([
                'knowledge_area_id' => $knowledgeArea,
            ])
            ->get();
    }

    public function getBestProjectsByTeachingLevel(int|ProjectTeachingLevelEnum $teachingLevel, string $eventUuid): Builder
    {
        if ($teachingLevel instanceof ProjectTeachingLevelEnum) {
            $teachingLevel = $teachingLevel->value;
        }

        $builder = $this->bestProjectQuery()
            ->where([
                'event_uuid'                => $eventUuid,
                'project_teaching_level_id' => $teachingLevel,
            ])
            ->orderByDesc(
                'average_score',
            );

        $builder = $this->appendTiebreakerCriteria($builder);

        return $builder;
    }

    public function getBestBySubCriterion(string $eventUuid, ProjectTeachingLevelEnum|int $teachingLevel, EvaluationSubCriterionEnum|int $subCriterion): Collection
    {
        if ($subCriterion instanceof EvaluationSubCriterionEnum) {
            $subCriterion = $subCriterion->value;
        }

        if ($teachingLevel instanceof ProjectTeachingLevelEnum) {
            $teachingLevel = $teachingLevel->value;
        }

        $builder = $this->createModel()
            ->select([
                'projects.project_code',
                'projects.title',
                'projects.institution',
                'advisor_professor.name as advisor_professor_name',
                'co_advisor_professor.name as co_advisor_professor_name',
                'projects.students_name',
                'knowledge_areas.description as knowledge_area_description',
                'project_teaching_level.description as teaching_level_description',
                'project_categories.description as project_category_description',
                DB::raw('(SELECT AVG(`score`) FROM evaluations WHERE evaluations.project_uuid = `projects`.`uuid` AND `active` = 1 AND sub_criterion_id = ' . $subCriterion . ' GROUP BY project_uuid) as average_score'),
                'projects.evaluations_quantity',
            ])
            ->join('users AS advisor_professor', 'projects.advisor_professor_uuid', 'advisor_professor.uuid')
            ->join('users AS co_advisor_professor', 'projects.co_advisor_professor_uuid', 'co_advisor_professor.uuid')
            ->join('knowledge_areas', 'projects.knowledge_area_id', 'knowledge_areas.id')
            ->join('project_teaching_level', 'projects.project_teaching_level_id', 'project_teaching_level.id')
            ->join('project_categories', 'projects.project_category_id', 'project_categories.id')
            ->where([
                'event_uuid'                => $eventUuid,
                'project_teaching_level_id' => $teachingLevel,
            ])
            ->orderByDesc(function ($query) use ($subCriterion) {
                $query->select([
                    DB::raw('AVG(`score`)'),
                ])
                    ->from('evaluations')
                    ->groupBy('project_uuid')
                    ->where([
                        'evaluations.project_uuid' => DB::raw('projects.uuid'),
                        'active'                   => true,
                        'sub_criterion_id'         => $subCriterion,
                    ]);
            });

        $builder = $this->appendTiebreakerCriteria($builder);

        return $builder
            ->limit(3)
            ->get();
    }

    private function appendTiebreakerCriteria(Builder $builder): Builder
    {
        return $builder->orderByDesc(
                $this->evaluationRepository
                    ->getBuilderAverageBySubCriterion(
                        EvaluationSubCriterionEnum::BANNER,
                    ),
            )
            ->orderByDesc(
                $this->evaluationRepository
                    ->getBuilderAverageBySubCriterion(
                        EvaluationSubCriterionEnum::WORK_REPORT,
                    ),
            );
    }

    private function bestProjectQuery(): Builder
    {
        return $this->createModel()
            ->select([
                'projects.project_code',
                'projects.title',
                'projects.institution',
                'advisor_professor.name as advisor_professor_name',
                'co_advisor_professor.name as co_advisor_professor_name',
                'projects.students_name',
                'knowledge_areas.description as knowledge_area_description',
                'project_teaching_level.description as teaching_level_description',
                'project_categories.description as project_category_description',
                'projects.average_score',
                'projects.evaluations_quantity',
            ])
            ->join('users AS advisor_professor', 'projects.advisor_professor_uuid', 'advisor_professor.uuid')
            ->join('users AS co_advisor_professor', 'projects.co_advisor_professor_uuid', 'co_advisor_professor.uuid')
            ->join('knowledge_areas', 'projects.knowledge_area_id', 'knowledge_areas.id')
            ->join('project_teaching_level', 'projects.project_teaching_level_id', 'project_teaching_level.id')
            ->join('project_categories', 'projects.project_category_id', 'project_categories.id');
    }
}
