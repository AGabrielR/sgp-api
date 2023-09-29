<?php

namespace App\Http\Resources\Project;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ListProjectEvaluatorResource extends JsonResource
{
    public function toArray(Request $request)
    {
        return [
            'uuid'     => $this->project_uuid,
            'title'    => $this->title,
            'location' => $this->location,
        ];
    }
}