<?php

namespace Database\Seeders\Production;

use App\Domain\Enum\RoleEnum;
use App\Domain\Repositories\EventRepository;
use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventSeeder extends Seeder
{
    public function run()
    {
        /* @var $eventRepository EventRepository */
        $eventRepository = app(EventRepository::class);
        $initialDate = Carbon::createFromFormat('Y-m-d', '2023-10-02')->startOfDay()->toDateTimeString();
        $finalDate   = Carbon::createFromFormat('Y-m-d', '2023-10-03')->endOfDay()->toDateTimeString();

        Event::insertOrIgnore([
            'uuid'         => '6e54a1a8-99ec-45a1-9c9e-61c01f89117b',
            'description'  => 'Fecitecx 2023',
            'initial_date' => $initialDate,
            'final_date'   => $finalDate,
        ]);

        $initialDate = Carbon::createFromFormat('Y-m-d', '2024-11-07')->startOfDay()->toDateTimeString();
        $finalDate   = Carbon::createFromFormat('Y-m-d', '2024-11-07')->endOfDay()->toDateTimeString();

        $insertQtd = Event::insertOrIgnore([
            'uuid'         => '9d5cfbeb-ff2c-423e-bdb6-5d8291d6c7e2',
            'description'  => 'Fecitecx 2024',
            'initial_date' => $initialDate,
            'final_date'   => $finalDate,
        ]);

        if ($insertQtd > 0) {
            $event = Event::where('uuid', '9d5cfbeb-ff2c-423e-bdb6-5d8291d6c7e2')->first();

            $eventRepository->saveKnowledgeAreasToEvent($event->uuid);
            $eventRepository->saveCriterionToEvent($event->uuid);
        }
    }
}