<?php

namespace App\Domain\Repositories;

use App\Models\Permission;

class PermissionRepository extends RepositoryAbstract
{
    protected $model = Permission::class;
}
