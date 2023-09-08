<?php

namespace Database\Seeders\Production;

use App\Domain\Enum\ProjectCategoryEnum;
use App\Models\ProjectCategory;
use Illuminate\Database\Seeder;

class ProjectCategorySeeder extends Seeder
{
    public function run()
    {
        foreach (ProjectCategoryEnum::cases() as $projectCategory) {
            ProjectCategory::insertOrIgnore([
                'id'          => $projectCategory->value,
                'description' => $projectCategory->name(),
            ]);
        }
    }
}