<?php

namespace App\Domain\Repositories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Builder;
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

    public function updateAverage(float $average, string $projectUuid, string $eventUuid): void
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
}