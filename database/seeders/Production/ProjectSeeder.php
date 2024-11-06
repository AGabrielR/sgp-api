<?php

namespace Database\Seeders\Production;

use App\Domain\Repositories\ProjectRepository;
use App\Domain\Services\ProjectService;
use Database\Seeders\ProjectsImport\FormatProjectsImport;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $formatProjectsImport = app(FormatProjectsImport::class);
        $projects             = $formatProjectsImport->format();

        $projectService    = app(ProjectService::class);
        $projectRepository = app(ProjectRepository::class);

        foreach ($projects as $project) {
            if (!$projectRepository->existsProjectByTitleAndEvent(
                $project['title'],
                $project['event_uuid']
            )) {
                $projectService->create($project);
            } else {
                $projectService->update($project);
            }
        }
    }
}