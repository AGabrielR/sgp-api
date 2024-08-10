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
            'confirm_new_password' => 'string|required|same:new_password',
        ];
    }

    public function attributes(): array
    {
        return [
            'email'                => 'E-mail',
            'token'                => 'Token',
            'new_password'         => 'Nova senha',
            'confirm_new_password' => 'Confirmação da nova senha',
        ];
    }
}