<?php

namespace App\Http\Resources\Auth;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LoginResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $knowledgeAreas = [];

        foreach ($this->knowledgeArea as $knowledgeArea) {
            $knowledgeAreas[] = [
                'id'          => $knowledgeArea->id,
                'prefix'      => $knowledgeArea->prefix,
                'description' => $knowledgeArea->description,
            ];
        }

        return [
            'uuid'               => $this->uuid,
            'name'               => $this->name,
            'email'              => $this->email,
            'temporary_password' => $this->temporary_password,
            'knowledgeAreas'     => $knowledgeAreas,
        ];
    }
}
