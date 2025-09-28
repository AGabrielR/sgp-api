<?php

namespace App\Http\Requests\Event;

use App\Http\Requests\FormRequestAbstract;

class UpdateEventRequest extends FormRequestAbstract
{
  
    protected function prepareForValidation()
    {
        $this->merge([
            'uuid'     => $this->uuid,
        ]);
    }

    public function rules(): array
    {
        return [
            'uuid'         => 'required|uuid|exists:events,uuid',
            'description'  => 'required|string',
            'initial_date' => 'required|date|date_format:Y-m-d H:i:s',
            'final_date'   => 'required|date|date_format:Y-m-d H:i:s',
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
