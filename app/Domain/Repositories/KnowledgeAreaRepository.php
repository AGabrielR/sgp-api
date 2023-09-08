<?php

namespace App\Domain\Repositories;

use App\Models\KnowledgeArea;
use Illuminate\Support\Facades\DB;

class KnowledgeAreaRepository extends RepositoryAbstract
{
    protected $model = KnowledgeArea::class;

    public function syncAreasToEvent(array $knowledgeAreaIds, string $eventUuid): void
    {
        $syncsToInsert = [];

        foreach ($knowledgeAreaIds as &$knowledgeAreaId) {
            $syncsToInsert[] = [
                'event_uuid'        => $eventUuid,
                'knowledge_area_id' => $knowledgeAreaId,
            ];
        }

        DB::table('event_knowledge_areas')
            ->insertOrIgnore($syncsToInsert);
    }

    public function syncForUser(array $knowledgeAreaIds, string $userUuid): void
    {
        $syncsToInsert = [];

        foreach ($knowledgeAreaIds as &$knowledgeAreaId) {
            $syncsToInsert[] = [
                'user_uuid'        => $userUuid,
                'knowledge_area_id' => $knowledgeAreaId,
            ];
        }

        DB::table('user_knowledge_areas')
            ->insertOrIgnore($syncsToInsert);
    }
}