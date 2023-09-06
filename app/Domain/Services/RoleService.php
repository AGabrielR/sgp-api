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

    public function findRoleByEventUuid(string $eventUuid = null): ?Role
    {
        if (!$eventUuid) {
            $eventUuid = getRedisSession()['event']['event_uuid'];
        }

        $role = $this->roleRepository->findRoleByEventUuid($eventUuid);

        if (!$role) {
            throw new UnauthorizedHttpException('', __('exception.auth.no_permission'));
        }

        auth()->user()->roleUuid = $role->uuid;

        return $role;
    }
}
