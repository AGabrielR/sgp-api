<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Role extends BaseModelWithUuid
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'level',
        'is_admin',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_uuid', 'uuid');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class, 'role_permission', 'role_uuid', 'permission_uuid');
    }
}
