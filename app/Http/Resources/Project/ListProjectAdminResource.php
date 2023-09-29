<?php

namespace App\Http\Resources\Project;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ListProjectAdminResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid'                 => $this->uuid,
            'code'                 => $this->project_code,
            'location'             => $this->location,
            'title'                => $this->title,
            'teaching_level'       => $this->teaching_level_description,
            'knowledge_area'       => $this->knowledge_area_description,
            'category'             => $this->category_description,
            'evaluations_quantity' => $this->evaluations_quantity,
            'average'              => (float)$this->average_score,
        ];
    }
}




