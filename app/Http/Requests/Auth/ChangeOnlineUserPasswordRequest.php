<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\FormRequestAbstract;

class ChangeOnlineUserPasswordRequest extends FormRequestAbstract
{
    public function rules(): array
    {
        return [
            'new_password' => 'string|required',
        ];
    }
}