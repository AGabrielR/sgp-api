<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\FormRequestAbstract;

class SavePermissionsByEventRequest extends FormRequestAbstract
{
    public function rules(): array
    {
        return [
            'event_uuid' => ['required', 'uuid']
        ];
    }
}
