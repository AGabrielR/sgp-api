<?php

namespace Database\Seeders\Production;

use App\Domain\Enum\ModuleEnum;
use App\Domain\Enum\RoleEnum;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        foreach (RoleEnum::cases() as $role) {
            if ($role->admin()) {
                $permissions = Permission::get(['uuid']);
                foreach ($permissions as &$permission) {
                    DB::table('role_permission')
                        ->insert([
                            'role_uuid'       => $role->uuid(),
                            'permission_uuid' => $permission->uuid,
                        ]);
                }
            }

            if ($role->evaluator()) {
                $permissions = Permission::get('uuid')
                    ->where('module_id', ModuleEnum::EVALUATIONS)
                    ->where('action', 'create');

                foreach ($permissions as &$permission) {
                    DB::table('role_permission')
                        ->insert([
                            'role_uuid'       => $role->uuid(),
                            'permission_uuid' => $permission->uuid,
                        ]);
                }
            }
        }
    }
}