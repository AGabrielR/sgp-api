<?php

namespace App\Http\Requests\User;

use App\Domain\Enum\KnowledgeAreasEnum;
use App\Http\Requests\FormRequestAbstract;

class CreateEvaluatorRequest extends FormRequestAbstract
{
    public function rules(): array
    {
        return [
            'name'              => 'required|string',
            'email'             => 'required|string|unique:users,email',
            'contact'           => 'required|string|size:11',
            'document'          => 'required|string|min_digits:11',
            'password'          => 'required|string|size:4',
            'knowledge_areas'   => 'required|array',
            'knowledge_areas.*' => 'required|in:' . implode(',', KnowledgeAreasEnum::values()),
        ];
    }

    public function attributes(): array
    {
        return [
            'name'             => 'Nome',
            'email'            => 'E-mail',
            'contact'          => 'Telefone',
            'document'         => 'Documento',
            'password'         => 'Senha',
            'confirm_password' => 'Confirmação da Senha',
            'knowledge_areas'  => 'Áreas do Conhecimento',
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'contact'  => unmask($this->contact),
            'document' => unmask($this->document),
            'password' => substr(unmask($this->document), 0, 4),
        ]);
    }
}