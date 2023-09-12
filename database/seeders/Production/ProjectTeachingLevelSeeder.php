<?php

namespace Database\Seeders\Production;

use App\Domain\Enum\ProjectTeachingLevelEnum;
use App\Models\ProjectTeachingLevel;
use Illuminate\Database\Seeder;

class ProjectTeachingLevelSeeder extends Seeder
{
    public function run()
    {
        foreach (ProjectTeachingLevelEnum::cases() as $projectCategory) {
            ProjectTeachingLevel::insertOrIgnore([
                'id'          => $projectCategory->value,
                'description' => $projectCategory->name(),
            ]);
        }
    }
}