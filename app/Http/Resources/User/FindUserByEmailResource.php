<?php

namespace App\Http\Resources\User;

use App\Domain\Services\RoleService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FindUserByEmailResource extends JsonResource
{
    public function toArray(Request $request)
    {
        $roleService = app(RoleService::class);

        foreach ($this->events as &$event) {
            $event->role = $roleService->findRoleByEventUuid($event->uuid);

            $event = [
                'uuid'         => $event->uuid,
                'description'  => $event->description,
                'initial_date' => Carbon::createFromFormat('Y-m-d H:i:s', $event->initial_date)->toDateTimeString(),
                'final_date'   => Carbon::createFromFormat('Y-m-d H:i:s', $event->final_date)->toDateTimeString(),
                'role'         => [
                    'uuid'       => $event->role->uuid,
                    'name'       => $event->role->name,
                    'searchable' => $event->role->searchable,
                ],
            ];
        }

        foreach ($this->knowledgeArea as $key => $knowledgeArea) {
            $this->knowledgeArea[$key] = [
                'id'          => $knowledgeArea->id,
                'description' => $knowledgeArea->description,
                'prefix'      => $knowledgeArea->prefix,
            ];
        }

        return [
            'uuid'          => $this->uuid,
            'name'          => $this->name,
            'email'         => $this->email,
            'contact'       => $this->contact,
            'document'      => $this->document,
            'created_at'    => $this->created_at?->toDateTimeString(),
            'updated_at'    => $this->updated_at?->toDateTimeString(),
            'events'        => $event,
            'knowledgeArea' => $this->knowledgeArea,
        ];
    }
}