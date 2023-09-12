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
}