<?php

namespace App\Http\Resources\User;

use App\Domain\Services\RoleService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FindUserByUuidResource extends JsonResource
{
    public function toArray(Request $request)
    {
        /*foreach ($this->events as &$event) {
            $event = [
                'uuid'         => $event->uuid,
                'description'  => $event->description,
                'initial_date' => Carbon::createFromFormat('Y-m-d H:i:s', $event->initial_date)->toDateTimeString(),
                'final_date'   => Carbon::createFromFormat('Y-m-d H:i:s', $event->final_date)->toDateTimeString(),
            ];
        }*/

        foreach ($this->knowledgeAreas as $key => $knowledgeArea) {
            $this->knowledgeAreas[$key] = [
                'id'          => $knowledgeArea->id,
                'description' => $knowledgeArea->description,
                'prefix'      => $knowledgeArea->prefix,
            ];
        }

        return [
            'uuid'            => $this->uuid,
            'name'            => $this->name,
            'email'           => $this->email,
            'contact'         => $this->contact,
            'document'        => $this->document,
            'created_at'      => $this->created_at?->toDateTimeString(),
            'updated_at'      => $this->updated_at?->toDateTimeString(),
//            'events'          => $event,
            'knowledge_areas' => $this->knowledgeAreas,
            'is_approved'     => $this->is_approved,
            'role'            => [
                'uuid'       => $this->role->uuid,
                'name'       => $this->role->name,
                'searchable' => $this->role->searchable,
            ],
        ];
    }
}
