<?php

namespace App\Http\Resources\Event;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ListUserEventsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'text'  => strtoupper("$this->event_description - $this->role_name"),
            'value' => $this->event_uuid,
        ];
    }
}
