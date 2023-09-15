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
            if ($role->evaluator()) {
                $permissions = Permission::query()
                    ->where('module_id', ModuleEnum::EVALUATIONS)
                    ->where('action', 'create')
                    ->get(['uuid']);

                foreach ($permissions as &$permission) {
                    DB::table('role_permission')
                        ->insertOrIgnore([
                            'role_uuid'       => $role->uuid(),
                            'permission_uuid' => $permission->uuid,
                        ]);
                }
            }
        }
    }
}