<?php

namespace App\Http\Requests\User;

use App\Domain\Enum\KnowledgeAreasEnum;
use App\Http\Requests\FormRequestAbstract;
use Illuminate\Validation\Rule;

class EditUserRequest extends FormRequestAbstract
{
    protected function prepareForValidation()
    {
        $this->merge([
            'uuid'     => $this->uuid,
            'document' => unmask($this->document ?? ''),
            'contact'  => unmask($this->contact ?? ''),
        ]);
    }

    public function rules(): array
    {
        return [
            'uuid'              => 'uuid|exists:users,uuid|required',
            'name'              => 'string|required',
            'email'             => [
                'email',
                'required',
                Rule::unique('users', 'email')->ignore($this->uuid, 'uuid'),
            ],
            'contact'           => 'numeric|digits:11|required',
            'document'          => 'numeric|cpf',
            'knowledge_areas'   => 'array|required|max:' . count(KnowledgeAreasEnum::values()),
            'knowledge_areas.*' => [
                'integer',
                Rule::in(KnowledgeAreasEnum::values()),
            ],
            'change_password'   => 'required|bool',
            'is_approved'       => 'required|bool',
        ];
    }
}