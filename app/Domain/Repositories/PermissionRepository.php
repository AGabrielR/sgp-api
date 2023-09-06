<?php

namespace App\Domain\Repositories;

use App\Models\Permission;
use Illuminate\Database\Eloquent\Collection;

class PermissionRepository extends RepositoryAbstract
{
    protected $model = Permission::class;
}
