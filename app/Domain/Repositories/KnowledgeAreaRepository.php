<?php

namespace App\Domain\Repositories;

use App\Domain\Enum\KnowledgeAreasEnum;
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
            ->where('user_uuid', $userUuid)
            ->delete();

        DB::table('user_knowledge_areas')
            ->insertOrIgnore($syncsToInsert);
    }

    public function getLastInserted(int|KnowledgeAreasEnum $knowledgeArea, string $eventUuid): int
    {
        if ($knowledgeArea instanceof KnowledgeAreasEnum) {
            $knowledgeArea = $knowledgeArea->value;
        }

        return $this->createModel()
            ->setTable('event_knowledge_areas')
            ->select('last_inserted')
            ->where([
                'knowledge_area_id' => $knowledgeArea,
                'event_uuid'        => $eventUuid,
            ])
            ->get()
            ->first()
            ->last_inserted;
    }

    public function incrementLastInserted(int|KnowledgeAreasEnum $knowledgeArea, string $eventUuid): int
    {
        if ($knowledgeArea instanceof KnowledgeAreasEnum) {
            $knowledgeArea = $knowledgeArea->value;
        }

        return $this->createModel()
            ->setTable('event_knowledge_areas')
            ->where([
                'knowledge_area_id' => $knowledgeArea,
                'event_uuid'        => $eventUuid,
            ])
            ->increment('last_inserted', 1);
    }
}