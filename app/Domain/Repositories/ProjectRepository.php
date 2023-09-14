<?php

namespace App\Domain\Repositories;

use App\Models\Project;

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
}