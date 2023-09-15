<?php

namespace Database\Seeders\Production;

use App\Domain\Enum\EvaluationCriterionEnum;
use App\Models\Criterion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CriterionSeeder extends Seeder
{
    public function run()
    {
        $criteriaToInsert      = [];
        $criteriaEventToInsert = [];

        foreach (EvaluationCriterionEnum::cases() as $criterion) {
            $criteriaToInsert[] = [
                'id'                  => $criterion->value,
                'description'         => $criterion->name(),
                'project_category_id' => $criterion->category()?->value,
            ];

            $criteriaEventToInsert[] = [
                'criterion_id' => $criterion->value,
                'event_uuid'   => '6e54a1a8-99ec-45a1-9c9e-61c01f89117b',
            ];
        }

        Criterion::upsert($criteriaToInsert, ['id'], [
            'description',
            'project_category_id',
        ]);

        DB::table('criterion_event')
            ->insertOrIgnore($criteriaEventToInsert);
    }
}