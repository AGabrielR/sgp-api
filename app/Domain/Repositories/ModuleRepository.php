<?php

namespace App\Domain\Repositories;

use App\Models\Module;
use App\Models\Permission;
use Illuminate\Database\Eloquent\Collection;

class ModuleRepository extends RepositoryAbstract
{
    protected $model = Module::class;

    public function findPermissionsByEventAndRole(string $eventUuid, string $roleUuid): Collection
    {
        $modules = $this->createModel()
            ->query()
            ->select([
                'id',
                'searchable as description'
            ])
            ->get();

        foreach ($modules as $module) {
            if (getRedisSession()['role']['is_admin']) {
                $permissions = Permission::query()
                    ->select([
                        'permissions.action as description'
                    ])
                    ->where('module_id', $module->id)
                    ->get()
                    ->toArray();

                $module->permissions = $permissions;
                continue;
            }

            $permissions = Permission::query()
                ->select([
                    'permissions.action as description'
                ])
                ->join('modules', 'modules.id', 'permissions.module_id')
                ->join('role_permission', 'role_permission.permission_uuid', 'permissions.uuid')
                ->join('user_role_event', function ($query) use ($eventUuid, $roleUuid) {
                    return $query->on('user_role_event.role_uuid', 'role_permission.role_uuid')
                        ->where('user_role_event.event_uuid', $eventUuid)
                        ->where('user_role_event.role_uuid', $roleUuid);
                })
                ->where('permissions.module_id', $module->id)
                ->get()
                ->toArray();


            $module->permissions = $permissions;
        }

        return $modules;
    }
}
