<?php

namespace App\Domain\Repositories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Collection;

class EventRepository extends RepositoryAbstract
{
    protected $model = Event::class;

    public function listUserEvents(string $userUuid): ?Collection
    {
        return $this->createModel()
            ->select([
                'events.uuid as event_uuid',
                'events.description as event_description',
                'roles.name as role_name'
            ])
            ->join('user_role_event', 'events.uuid', 'user_role_event.event_uuid')
            ->join('roles', 'roles.uuid', 'user_role_event.role_uuid')
            ->where('user_uuid', $userUuid)
            ->get();
    }
}
