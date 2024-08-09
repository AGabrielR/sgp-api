<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\FormRequestAbstract;

class ResetPasswordRequest extends FormRequestAbstract
{
    public function rules(): array
    {
        return [
            'email' => 'email|required'
        ];
    }
}