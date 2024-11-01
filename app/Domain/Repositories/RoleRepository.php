<?php

namespace App\Domain\Repositories;

use App\Models\Role;

class RoleRepository extends RepositoryAbstract
{
    protected $model = Role::class;

    public function findRoleByUserUuid(string $userUuid): ?Role
    {
        return $this->createModel()
            ->join('users', 'users.role_uuid', 'roles.uuid')
            ->where('users.uuid', $userUuid)
            ->first();
    }
}
