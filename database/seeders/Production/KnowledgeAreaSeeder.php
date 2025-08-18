<?php

namespace Database\Seeders\Production;

use App\Domain\Enum\KnowledgeAreasEnum;
use App\Domain\Repositories\KnowledgeAreaRepository;
use App\Domain\Repositories\ProjectRepository;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KnowledgeAreaSeeder extends Seeder
{
    public function run()
    {
        foreach (KnowledgeAreasEnum::cases() as $knowledgeArea) {
            DB::table('knowledge_areas')
                ->insertOrIgnore(
                    [
                        'id'          => $knowledgeArea->value,
                        'prefix'      => $knowledgeArea->prefix(),
                        'description' => $knowledgeArea->name(),
                    ],
                );

            /** @var ProjectRepository $projectRepository */
            $projectRepository = app(ProjectRepository::class);

            $projectsEvent = $projectRepository->findBy('event_uuid', '6e54a1a8-99ec-45a1-9c9e-61c01f89117b');
            $projectsKnowledgeArea = $projectsEvent->where('knowledge_area_id', $knowledgeArea);
            $lastInserted = $projectsKnowledgeArea->count();

            DB::table('event_knowledge_areas')
                ->upsert(
                    [
                        'event_uuid'          => '6e54a1a8-99ec-45a1-9c9e-61c01f89117b',
                        'knowledge_area_id'   => $knowledgeArea->value,
                        'minimum_evaluations' => 0,
                        'last_inserted'       => $lastInserted,
                    ], ['event_uuid', 'knowledge_area_id'], ['minimum_evaluations', 'last_inserted',]
                );
        }
    }
}