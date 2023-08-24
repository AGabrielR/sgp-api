<?php

namespace App\Http\Requests\Auth;

use App\Http\Requests\FormRequestAbstract;
use Illuminate\Contracts\Validation\Validator;
//use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequestAbstract
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'email'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ];
    }
}
