<?php

namespace App\Http\Resources\Auth;

use App\Domain\Repositories\ModuleRepository;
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

        foreach ($this->knowledgeAreas as $knowledgeArea) {
            $knowledgeAreas[] = [
                'id'          => $knowledgeArea->id,
                'prefix'      => $knowledgeArea->prefix,
                'description' => $knowledgeArea->description,
            ];
        }

        /** @var ModuleRepository $moduleRepository */
        $moduleRepository = app(ModuleRepository::class);

        $permissions = $moduleRepository->findPermissionsByRole($this->role->uuid);

        $permissions = PermissionsByEventResource::collection($permissions);

        $permissionsFormatted = '{' . str_replace([
                '{',
                '}',
            ], '', substr(json_encode($permissions->jsonSerialize()), 1, -1)) . '}';

        $permissionsFormatted = json_decode($permissionsFormatted, true);

        return [
            'uuid'               => $this->uuid,
            'name'               => $this->name,
            'email'              => $this->email,
            'temporary_password' => $this->temporary_password,
            'knowledgeAreas'     => $knowledgeAreas,
            'is_approved'        => $this->is_approved,
            'role'               => [
                'uuid'         => $this->role->uuid,
                'name'         => $this->role->name,
                'level'        => $this->role->level,
                'is_admin'     => (bool)$this->role->is_admin,
                'is_evaluator' => (bool)$this->role->is_evaluator,
            ],
            'permissions'        => $permissionsFormatted,
        ];
    }
}
