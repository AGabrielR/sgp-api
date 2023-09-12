<?php

namespace App\Http\Resources\Auth;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoleAndPermissionsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'role'        => [
                'uuid'         => $this['role']->uuid,
                'name'         => $this['role']->name,
                'is_admin'     => !!$this['role']->is_admin,
                'is_evaluator' => !!$this['role']->is_evaluator,
            ],
            'permissions' => $this['permissions'],
        ];
    }
}