<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\FormRequestAbstract;

class ChangeUserPasswordRequest extends FormRequestAbstract
{
    public function rules(): array
    {
        return [
            'email'                => 'email|required',
            'token'                => 'string|required',
            'new_password'         => 'string|required',
            'new_password_confirm' => 'string|required|same:new_password',
        ];
    }
}