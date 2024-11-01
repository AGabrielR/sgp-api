<?php

namespace App\Domain\Services;

use App\Domain\Repositories\RoleRepository;
use App\Models\Role;
use Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException;

class RoleService
{
    public function __construct(
        private RoleRepository $roleRepository,
    ){
    }

    public function findRoleByUserUuid(string $userUuid = null): ?Role
    {
        if (!$userUuid) {
            $userUuid = getRedisSession()['uuid'];
        }

        $role = $this->roleRepository->findRoleByUserUuid($userUuid);

        if (!$role) {
            throw new UnauthorizedHttpException('', __('exception.auth.no_permission'));
        }

        return $role;
    }
}
