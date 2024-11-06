<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ListUsersResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $knowledgeAreas = [];

        foreach ($this->knowledgeAreas as $knowledgeArea) {
            $knowledgeAreas[] = [
                'prefix'      => $knowledgeArea['prefix'],
                'description' => $knowledgeArea['description'],
            ];
        }

        return [
            'uuid'               => $this->uuid,
            'name'               => $this->name,
            'email'              => $this->email,
            'is_approved'        => $this->is_approved,
            'contact'            => $this->contact,
            'document'           => $this->document,
            'temporary_password' => $this->temporary_password,
            'knowledge_areas'    => $knowledgeAreas,
            'role'               => [
                'uuid'         => $this->role->uuid,
                'name'         => $this->role->name,
                'is_evaluator' => $this->role->is_evaluator,
                'is_admin'     => $this->role->is_admin,
            ],
        ];
    }
}