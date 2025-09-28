<?php

namespace App\Http\Resources\Event;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ListUserEventsResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid'            => $this->event_uuid,
            'description'      => strtoupper($this->event_description),
            'initial_datetime' => $this->initial_datetime,
            'final_datetime'   => $this->final_datetime,
        ];
    }
}
