<?php

namespace Database\Seeders;

use Database\Seeders\Production\CriterionSeeder;
use Database\Seeders\Production\EvaluatorsSeeder;
use Database\Seeders\Production\EventSeeder;
use Database\Seeders\Production\KnowledgeAreaSeeder;
use Database\Seeders\Production\ModuleSeeder;
use Database\Seeders\Production\PermissionSeeder;
use Database\Seeders\Production\ProjectCategorySeeder;
use Database\Seeders\Production\ProjectSeeder;
use Database\Seeders\Production\ProjectTeachingLevelSeeder;
use Database\Seeders\Production\RolePermissionSeeder;
use Database\Seeders\Production\RoleSeeder;
use Database\Seeders\Production\SubCriterionSeeder;
use Database\Seeders\Production\UserSeeder;
use Illuminate\Database\Seeder;

class ProductionSeeder extends Seeder
{
    private array $seeders = [
//        RoleSeeder::class,
//        UserSeeder::class,
//        ModuleSeeder::class,
//        PermissionSeeder::class,
//        EventSeeder::class,
 //       RolePermissionSeeder::class,
  //      KnowledgeAreaSeeder::class,
   //     ProjectTeachingLevelSeeder::class,
   //     ProjectCategorySeeder::class,
   //     CriterionSeeder::class,
   //     SubCriterionSeeder::class,
        ProjectSeeder::class,
   //     EvaluatorsSeeder::class,
    ];

    public function run()
    {
        $this->call(
            $this->seeders,
        );
    }
}
