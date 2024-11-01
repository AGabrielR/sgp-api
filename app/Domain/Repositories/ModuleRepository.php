<?php

namespace App\Domain\Repositories;

use App\Models\Module;
use App\Models\Permission;
use Illuminate\Database\Eloquent\Collection;

class ModuleRepository extends RepositoryAbstract
{
    protected $model = Module::class;

    public function findPermissionsByRole(string $roleUuid): Collection
    {
        $modules = $this->createModel()
            ->query()
            ->select([
                'id',
                'searchable as description'
            ])
            ->get();

        foreach ($modules as $module) {
            $permissions = Permission::query()
                ->select([
                    'permissions.action as description'
                ])
                ->join('modules', 'modules.id', 'permissions.module_id')
                ->join('role_permission', 'role_permission.permission_uuid', 'permissions.uuid')
                ->where('permissions.module_id', $module->id)
                ->where('role_permission.role_uuid', $roleUuid)
                ->get()
                ->toArray();


            $module->permissions = $permissions;
        }

        return $modules;
    }
}
