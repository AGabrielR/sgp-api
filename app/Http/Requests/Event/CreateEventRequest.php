<?php

namespace App\Http\Requests\Event;

use App\Http\Requests\FormRequestAbstract;

class CreateEventRequest extends FormRequestAbstract
{
    public function rules(): array
    {
        return [
            'description'  => 'required|string',
            'initial_date' => 'required|date|date_format:Y-m-d',
            'final_date'   => 'required|date|date_format:Y-m-d',
        ];
    }

    public function attributes(): array
    {
        return [
            'description'  => 'Nome do evento',
            'initial_date' => 'Data do início do evento',
            'final_date'   => 'Data do fim do evento',
        ];
    }
}
