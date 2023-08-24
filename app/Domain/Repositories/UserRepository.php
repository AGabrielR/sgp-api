<?php

namespace App\Domain\Repositories;

use App\Models\User;

class UserRepository extends RepositoryAbstract
{
    protected $model = User::class;

    public function findForLogin(string $email): ?User
    {
        return $this->createModel()
            ->select(['*'])
            ->where([
                'email' => $email,
            ])
            ->first();
    }
}
