<?php

namespace App\Domain\Services;

use App\Domain\Repositories\EventRepository;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class EventService
{
    public function __construct(
        private EventRepository $eventRepository,
    ){
    }

    public function create(array $attributes): Model
    {
        $attributes['final_date'] = Carbon::createFromFormat('Y-m-d', $attributes['final_date'])->endOfDay()->toDateTimeString();

        return $this->eventRepository->create($attributes);
    }

    public function listUserEvents(string $userUuid): ?Collection
    {
        return $this->eventRepository->listUserEvents($userUuid);
    }

    public function saveEventToSession(string $eventUuid)
    {
        $user = auth()->user();

        session()->put('eventUuid', $eventUuid);
    }
}
