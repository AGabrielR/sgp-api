<?php

namespace App\Domain\Repositories;

use App\Models\PasswordToken;

class PasswordTokenRepository extends RepositoryAbstract
{
    protected $model = PasswordToken::class;

    public function validateToken(string $token, string $email): ?PasswordToken
    {
        return $this->createModel()
            ->where('email', $email)
            ->where('token', $token)
            ->first();
    }
}