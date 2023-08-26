<?php

namespace App\Http\Resources\Event;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CreateEventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'uuid'        => $this->uuid,
            'description' => $this->description,
            'period'      => [
                'initial_date' => Carbon::createFromFormat('Y-m-d H:i:s', $this->initial_date)->format('d/m/Y H:i:s'),
                'final_date'   => Carbon::createFromFormat('Y-m-d H:i:s', $this->final_date)->format('d/m/Y H:i:s'),
            ],
        ];
    }
}
