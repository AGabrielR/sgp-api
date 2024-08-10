<?php

namespace Database\Seeders\Production;

use App\Domain\Enum\ModuleEnum;
use App\Domain\Enum\RoleEnum;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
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

                $this->savePermissions($permissions, $role);
            } else {
                if (in_array($role, [
                    RoleEnum::ADMINISTRATOR,
                    RoleEnum::SUPPORT,
                ])) {
                    $permissions = Permission::query()
                        ->get('uuid');

                    $this->savePermissions($permissions, $role);
                } else {
                    if ($role == RoleEnum::EVENT_COORDINATOR) {
                        $permissionUuids = [
                            'projects.create'        => '76135989-fec9-42b3-a79e-1e04b44b2c58',
                            'projects.update'        => '0fb0e412-3571-4455-acaf-86dff413aa7d',
                            'projects.inactivate'    => '0d8213eb-8407-4e2e-8754-968fc7c7470a',
                            'reports.access'         => '2f3b59e5-ff54-49a7-bb1a-bc797e78b363',
                            'evaluations.show'       => 'd93f6f68-3b90-4a2d-95fe-ea362f1fc472',
                            'evaluations.create'     => 'eb0ebbc5-3ec6-49cf-9d1d-41ba2bb7c5c4',
                            'evaluations.inactivate' => '63f6034a-3bf7-43ed-bfee-05069e9dc460',
                            'users.create'           => '0c6ed4a9-5bd5-41cc-b40b-bb44892a4b47',
                            'users.update'           => 'beacb6ba-b02f-4641-8f9c-0e1397c73ade',
                        ];

                        $permissions = Permission::query()
                            ->whereIn('uuid', array_values($permissionUuids))
                            ->get(['uuid']);

                        $this->savePermissions($permissions, $role);
                    }
                }


            }
        }
    }

    private function savePermissions(Collection $permissions, RoleEnum $role): void
    {
        foreach ($permissions as &$permission) {
            DB::table('role_permission')
                ->insertOrIgnore([
                    'role_uuid'       => $role->uuid(),
                    'permission_uuid' => $permission->uuid,
                ]);
        }
    }
}