<?php

namespace App\Http\Requests\KnowledgeArea;

use App\Http\Requests\FormRequestAbstract;

class SyncForEventRequest extends FormRequestAbstract
{
    public function rules(): array
    {
        return [
            'area_ids'   => 'required|array',
            'area_ids.*' => 'exists:knowledge_areas,id',
            'event_uuid' => 'sometimes',
        ];
    }
}