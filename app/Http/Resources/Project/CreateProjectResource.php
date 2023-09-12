<?php

namespace App\Http\Resources\Project;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CreateProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $advisorProfessor = [
            'uuid'  => $this->advisorProfessor->uuid,
            'name'  => $this->advisorProfessor->name,
            'email' => $this->advisorProfessor->email,
        ];

        $coAdvisorProfessor = [
            'uuid'  => $this->coAdvisorProfessor->uuid,
            'name'  => $this->coAdvisorProfessor->name,
            'email' => $this->coAdvisorProfessor->email,
        ];

        $event = [
            'uuid'        => $this->event->uuid,
            'description' => $this->event->description,
        ];

        $projectCategory = [
            'id'          => $this->projectCategory->id,
            'description' => $this->projectCategory->description,
        ];

        $teachingLevel = [
            'id'          => $this->teachingLevel->id,
            'description' => $this->teachingLevel->description,
        ];

        $formattedArray = [
            'uuid'              => $this->uuid,
            'code'              => $this->project_code,
            'title'             => $this->title,
            'institution'       => $this->institution,
            'advisor_professor' => $advisorProfessor,
            'students'          => $this->students_name,
            'event'             => $event,
            'category'          => $projectCategory,
            'teaching_level'    => $teachingLevel,
            'knowledge_area'    => [
                'id'          => $this->knowledge_area_id->value,
                'description' => $this->knowledge_area_id->name(),
            ],
        ];

        if ($advisorProfessor != $coAdvisorProfessor) {
            $formattedArray['co_advisor_professor'] = $coAdvisorProfessor;
        }

        return $formattedArray;
    }
}