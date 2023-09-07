<?php

namespace App\Domain\Repositories;

use App\Domain\Enum\RoleEnum;
use App\Models\Event;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class EventRepository extends RepositoryAbstract
{
    protected $model = Event::class;

    public function listUserEvents(string $userUuid): ?Collection
    {
        return $this->createModel()
            ->select([
                'events.uuid as event_uuid',
                'events.description as event_description',
                'roles.name as role_name',
            ])
            ->join('user_role_event', 'events.uuid', 'user_role_event.event_uuid')
            ->join('roles', 'roles.uuid', 'user_role_event.role_uuid')
            ->where('user_uuid', $userUuid)
            ->get();
    }

    public function saveAdminsToEvent(string $eventUuid): void
    {
        DB::table('user_role_event')
            ->insert([
                [
                    'user_uuid'  => 'da4d0039-6b0f-4d98-90e6-12f2bbb31765',
                    'role_uuid'  => RoleEnum::ADMINISTRATOR->uuid(),
                    'event_uuid' => $eventUuid,
                ],
                [
                    'user_uuid'  => '3632fa6d-605c-4a74-b472-b9a28395d16d',
                    'role_uuid'  => RoleEnum::SUPPORT->uuid(),
                    'event_uuid' => $eventUuid,
                ],
            ]);
    }
}
