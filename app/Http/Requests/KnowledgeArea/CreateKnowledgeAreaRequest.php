<?php

namespace App\Http\Requests\KnowledgeArea;

use App\Http\Requests\FormRequestAbstract;

class CreateKnowledgeAreaRequest extends FormRequestAbstract
{
    public function rules(): array
    {
        return [
            'prefix'      => 'required|string',
            'description' => 'required|string|uppercase',
        ];
    }
}