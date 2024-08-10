<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\FormRequestAbstract;

class ChangeOnlineUserPasswordRequest extends FormRequestAbstract
{
    public function rules(): array
    {
        return [
            'new_password'         => 'string|required',
            'confirm_new_password' => 'string|required|same:new_password',
        ];
    }

    public function attributes(): array
    {
        return [
            'new_password'         => 'Nova senha',
            'confirm_new_password' => 'Confirmação nova senha',
        ];
    }

    public function bodyParameters(): array
    {
        return [
            'new_password' => [
                'example' => 'newpassword@123',
            ],
            'confirm_password' => [
                'example' => 'newpassword@123',
            ],
        ];
    }
}