<?php

namespace App\Domain\Repositories;

use App\Domain\Enum\EvaluationCriterionEnum;
use App\Domain\Enum\KnowledgeAreasEnum;
use App\Domain\Enum\RoleEnum;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class EventRepository extends RepositoryAbstract
{
    protected $model = Event::class;

    public function listUserEvents(): ?Collection
    {
        return $this->createModel()
            ->select([
                'events.uuid as event_uuid',
                'events.description as event_description',
                'events.initial_date as initial_datetime',
                'events.final_date as final_datetime',
            ])
            ->when(getRedisSession()['role']['is_evaluator'], function ($query) {
                $query->where('initial_date', '>=', Carbon::now()->startOfYear()->format('Y-m-d H:i:s'));
            })
            ->get();
    }

    public function saveKnowledgeAreasToEvent(string $eventUuid): void
    {
        $values = [];

        foreach (KnowledgeAreasEnum::values() as $knowledgeArea) {
            $values[] = [
                'event_uuid'          => $eventUuid,
                'knowledge_area_id'   => $knowledgeArea,
                'last_inserted'       => 0,
                'minimum_evaluations' => 4,
            ];
        }

        DB::table('event_knowledge_areas')
            ->insert($values);
    }

    public function saveCriterionToEvent(string $eventUuid): void
    {
        $values = [];

        foreach (EvaluationCriterionEnum::values() as $criteria) {
            $values[] = [
                'event_uuid'   => $eventUuid,
                'criterion_id' => $criteria,
            ];
        }

        DB::table('criterion_event')
            ->insert($values);
    }

    public function getLastEventUuidSendMail(): ?string
    {
        return $this->createModel()
            ->where('final_date', '<=', now('America/Manaus'))
            ->where('email_sent', false)
            ->get()
            ->first()
            ?->uuid;
    }

    public function changeSentMail(string $eventUuid)
    {
        return $this->createModel()
            ->where('uuid', $eventUuid)
            ->update([
                'email_sent' => true,
            ]);
    }
}
