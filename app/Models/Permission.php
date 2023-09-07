<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Permission extends BaseModelWithUuid
{

    protected $fillable = [
        'description',
        'action',
        'module_id',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(Module::class, 'id', 'module_id');
    }

    public function role(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_permission', 'role_uuid', 'permission_uuid', 'uuid');
    }
}
