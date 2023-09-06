<?php

namespace App\Http\Resources\Auth;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PermissionsByEventResource extends JsonResource
{
    public function toArray(Request $request)
    {
        $permissionsArray = [];

        foreach ($this->permissions as $permission) {
            $permissionsArray[] = $permission['description'];
        }

        return [
            $this->description => $permissionsArray,
        ];
    }
}
