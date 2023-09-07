<?php

namespace App\Domain\Repositories;

use App\Models\Role;

class RoleRepository extends RepositoryAbstract
{
    protected $model = Role::class;

    public function findRoleByEventUuid(string $eventUuid): ?Role
    {
        return $this->createModel()
            ->join('user_role_event', function ($query) use ($eventUuid){
                return $query->on('user_role_event.role_uuid', 'roles.uuid')
                    ->where('user_uuid', auth()->user()->uuid)
                    ->where('event_uuid', $eventUuid);
            })
            ->first();
    }
}
