<?php

namespace App\Domain\Services;

use App\Domain\Repositories\ModuleRepository;
use App\Domain\Repositories\PermissionRepository;
use Illuminate\Database\Eloquent\Collection;

class PermissionService
{
    public function __construct(
        private PermissionRepository $permissionRepository,
        private ModuleRepository $moduleRepository,
    ){
    }

    public function findPermissionsByRole(string $roleUuid = null): Collection
    {
        $session = getRedisSession();

        if (!$roleUuid) {
            $roleUuid = $session['role']['uuid'];
        }

        return $this->moduleRepository->findPermissionsByRole($roleUuid);
    }
}
