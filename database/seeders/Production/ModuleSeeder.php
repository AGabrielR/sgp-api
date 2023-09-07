<?php

namespace Database\Seeders\Production;

use App\Domain\Enum\ModuleEnum;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModuleSeeder extends Seeder
{
    public function run()
    {
        foreach (ModuleEnum::cases() as $module) {
            DB::table('modules')->insertOrIgnore([
                'id'          => $module->value,
                'description' => $module->name(),
                'searchable'  => $module->searchable(),
            ]);
        }
    }
}
