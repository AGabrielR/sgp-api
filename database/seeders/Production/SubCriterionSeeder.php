<?php

namespace Database\Seeders\Production;

use App\Domain\Enum\EvaluationSubCriterionEnum;
use App\Models\SubCriterion;
use Illuminate\Database\Seeder;

class SubCriterionSeeder extends Seeder
{
    public function run()
    {
        $subCriteriaToInsert = [];

        foreach (EvaluationSubCriterionEnum::cases() as $subCriterion) {
            $subCriteriaToInsert[] = [
                'id'           => $subCriterion->value,
                'criterion_id' => $subCriterion->criterion()->value,
                'question'     => $subCriterion->name(),
                'active'       => true,
                'required'     => $subCriterion->required(),
            ];
        }

        SubCriterion::upsert($subCriteriaToInsert, ['id'], [
            'criterion_id',
            'question',
            'active',
            'required',
        ]);
    }
}