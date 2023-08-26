<?php

namespace App\Domain\Repositories;

use App\Models\User;

class UserRepository extends RepositoryAbstract
{
    protected $model = User::class;
}
