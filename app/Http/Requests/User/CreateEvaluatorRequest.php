<?php

namespace App\Http\Requests\User;

use App\Domain\Enum\KnowledgeAreasEnum;
use App\Http\Requests\FormRequestAbstract;

class CreateEvaluatorRequest extends FormRequestAbstract
{
    public function rules(): array
    {
        return [
            'event_uuid'       => 'required|uuid|exists:events,uuid',
            'name'             => 'required|string',
            'email'            => 'required|string|unique:users,email',
            'contact'          => 'required|string|size:11',
            'document'         => 'required|string|min_digits:11',
            'password'         => 'required|string|size:4',
            'knowledgeAreas'   => 'required|array',
            'knowledgeAreas.*' => 'required|in:' . implode(',', KnowledgeAreasEnum::values()),
        ];
    }

    protected function prepareForValidation()
    {
        $this->merge([
            'event_uuid'     => getRedisSession()['event']['event_uuid'],
            'contact'        => unmask($this->telefone),
            'document'       => unmask($this->cpf),
            'name'           => $this->nome,
            'password'       => substr(unmask($this->cpf), 0, 4),
            'knowledgeAreas' => $this->areas,
        ]);
    }
}