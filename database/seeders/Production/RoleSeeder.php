<?php

namespace Database\Seeders\Production;

use App\Domain\Enum\RoleEnum;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run()
    {
        $rolesInsert = [];

        foreach (RoleEnum::cases() as $role) {
            $rolesInsert[] = [
                'uuid'         => $role->uuid(),
                'name'         => $role->name(),
                'searchable'   => $role->searchable(),
                'level'        => $role->level(),
                'is_admin'     => $role->admin(),
                'is_evaluator' => $role->evaluator(),
            ];
        }
        Role::upsert($rolesInsert, 'searchable', ['name', 'level', 'is_admin', 'is_evaluator']);
    }
}