<?php

namespace App\Http\Requests\Evaluation;

use App\Domain\Enum\EvaluationSubCriterionEnum;
use App\Http\Requests\FormRequestAbstract;

class CreateEvaluationRequest extends FormRequestAbstract
{
    public function rules(): array
    {
        $subCriteria = implode(',', EvaluationSubCriterionEnum::values());

        return [
            'validationCode'                => 'required|string',
            'project_uuid'                   => 'required|uuid',
            'evaluations'                    => 'required|array',
            'evaluations.*'                  => 'required|array',
            'evaluations.*.sub_criterion_id' => 'required|numeric|in:' . $subCriteria,
            'evaluations.*.score'            => 'required|decimal:0,2|between:0,10',
        ];
    }

    public function attributes(): array
    {
        return [
            'project_uuid'                   => 'Uuid do Projeto',
            'evaluations'                    => 'Avaliações',
            'evaluations.*.sub_criterion_id' => 'Id do sub critério',
            'evaluations.*.score'            => 'Pontuação',
        ];
    }
}