<?php

namespace App\Http\Requests\KnowledgeArea;

use App\Http\Requests\FormRequestAbstract;

class SyncForOnlineUserRequest extends FormRequestAbstract
{
    public function rules(): array
    {
        return [
            'area_ids'   => 'required|array',
            'area_ids.*' => 'exists:knowledge_areas,id',
        ];
    }
}