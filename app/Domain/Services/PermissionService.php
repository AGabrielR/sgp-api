<?php

namespace App\Domain\Services;

use App\Domain\Repositories\PermissionRepository;

class PermissionService
{
    public function __construct(
        private PermissionRepository $permissionRepository,
    ){
    }
}
