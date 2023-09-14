<?php

namespace App\Http\Resources\Project;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StartProjectEvaluationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $subCriteria          = $this->subCriteria;
        $formattedSubCriteria = [];

        foreach ($subCriteria as $subCriterion) {
            $formattedSubCriteria[] = [
                'id'       => $subCriterion->id,
                'question' => $subCriterion->question,
                'required' => !!$subCriterion->required,
            ];
        }
        return [
            'id'           => $this->id,
            'title'        => $this->description,
            'sub_criteria' => $formattedSubCriteria,
        ];
    }
}