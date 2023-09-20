<?php

namespace App\Http\Requests\Evaluation;

use App\Http\Requests\FormRequestAbstract;

class ChangeEvaluationStatusRequest extends FormRequestAbstract
{
    public function rules(): array
    {
        return [
            'project_uuid' => 'required|uuid',
            'created_uuid' => 'required|uuid',
        ];
    }

}