<?php

namespace Database\Seeders\Production;

use App\Domain\Enum\ProjectCategoryEnum;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectCategorySeeder extends Seeder
{
    public function run()
    {
        $projectCategories = ProjectCategoryEnum::cases();

        $projectCategoriesInsert = [];

        foreach ($projectCategories as $projectCategory) {
            $projectCategoriesInsert[] = [
                'id'          => $projectCategory->value,
                'description' => $projectCategory->name(),
            ];
        }

        DB::table('project_categories')
            ->upsert(
                $projectCategoriesInsert
                , ['id'], ['description'],
            );
    }
}