<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CreateUserResource extends JsonResource
{
    public function toArray(Request $request)
    {
        $knowledgeAreasFormatted = [];

        foreach ($this->knowledgeAreas as $knowledgeArea) {
            $knowledgeAreasFormatted[] = $knowledgeArea->description;
        }

        return [
            'uuid'               => $this->uuid,
            'name'               => $this->name,
            'email'              => $this->email,
            'contact'            => $this->contact,
            'document'           => $this->document,
            'temporary_password' => $this->temporary_password,
            'role'               => $this->role->name,
            'is_approved'        => $this->is_approved,
            'knowledge_areas'    => $knowledgeAreasFormatted,
        ];
    }
}