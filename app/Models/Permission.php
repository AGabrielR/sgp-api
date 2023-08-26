<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Permission extends BaseModelWithUuid
{
    public function module(): HasOne
    {
        return $this->hasOne(Module::class, 'uuid', 'module_uuid');
    }

    public function roles(): MorphToMany
    {
        return $this->morphedByMany(Role::class, 'role_permission');
    }
}
