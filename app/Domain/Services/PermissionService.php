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

    public function findPermissionsByEventAndRole(string $eventUuid = null, string $roleUuid = null): Collection
    {
        if (!$eventUuid) {
            $eventUuid = getRedisSession()['event']['event_uuid'];
        }

        if (!$roleUuid) {
            $roleUuid = getRedisSession()['role']['uuid'];
        }

        return $this->moduleRepository->findPermissionsByEventAndRole($eventUuid, $roleUuid);
    }
}
