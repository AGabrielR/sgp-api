<?php

namespace App\Http\Requests\KnowledgeArea;

use App\Http\Requests\FormRequestAbstract;

class SyncForUserRequest extends FormRequestAbstract
{
    public function rules(): array
    {
        return [
            'area_ids'   => 'required|array',
            'area_ids.*' => 'exists:knowledge_areas,id',
            'user_uuid'  => 'required|uuid'
        ];
    }
}