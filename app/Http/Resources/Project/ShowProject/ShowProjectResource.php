<?php

namespace App\Http\Resources\Project\ShowProject;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShowProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid'                 => $this->uuid,
            'code'                 => $this->project_code,
            'title'                => $this->title,
            'location'             => $this->location,
            'advisor_professor'    => $this->advisorProfessor->name,
            'co_advisor_professor' => $this->coAdvisorProfessor->name,
            'institution'          => $this->institution,
            'teaching_level'       => $this->project_teaching_level_id->name(),
            'students_name'        => $this->students_name,
            'knowledge_area'       => $this->knowledge_area_id->name(),
            'category'             => $this->project_category_id->name(),
        ];
    }
}