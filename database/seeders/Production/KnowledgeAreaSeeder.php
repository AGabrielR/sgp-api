<?php

namespace Database\Seeders\Production;

use App\Domain\Enum\KnowledgeAreasEnum;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KnowledgeAreaSeeder extends Seeder
{
    public function run()
    {
        foreach (KnowledgeAreasEnum::cases() as $knowledgeArea) {
            DB::table('knowledge_areas')
                ->insertOrIgnore(
                    [
                        'id'          => $knowledgeArea->value,
                        'prefix'      => $knowledgeArea->prefix(),
                        'description' => $knowledgeArea->name(),
                    ],
                );
        }
    }
}