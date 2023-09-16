<?php

namespace App\Http\Requests\Project;

use App\Http\Requests\FormRequestAbstract;

class StartsEvaluationRequest extends FormRequestAbstract
{
    public function rules(): array
    {
        return [
            'project_code' => 'required|string',
            'project_uuid' => 'required|uuid',
        ];
    }

    public function attributes(): array
    {
        return [
            'project_code' => 'Código do Projeto',
            'project_uuid' => 'Uuid do Projeto',
        ];
    }

    public function bodyParameters(): array
    {
        return [
            'project_code' => [
                'example' => 'MDIS-1',
            ],
            'project_uuid' => [
                'example' => '9a1ec6c3-8a89-4825-bff2-69793af9a621',
            ],
        ];
    }
}