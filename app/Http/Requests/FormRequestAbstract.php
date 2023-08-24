<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpKernel\Exception\UnprocessableEntityHttpException;

class FormRequestAbstract extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function failedValidation(Validator $validator)
    {
        $message = __(
            $validator->errors()->all()[0],
            [
                'attribute' => $validator->errors()->keys()[0]
            ]
        );

        throw new UnprocessableEntityHttpException(__($message));
    }
}
