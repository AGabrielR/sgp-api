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
            'advisor_professor'    => [
                'name'  => $this->advisorProfessor->name,
                'email' => $this->advisorProfessor->email,
            ],
            'co_advisor_professor' => [
                'name'  => $this->coAdvisorProfessor->name,
                'email' => $this->coAdvisorProfessor->email,
            ],
            'institution'          => $this->institution,
            'teaching_level'       => $this->project_teaching_level_id->name(),
            'students_name'        => $this->students_name,
            'knowledge_area'       => $this->knowledge_area_id->name(),
            'category'             => $this->project_category_id->name(),
        ];
    }
}