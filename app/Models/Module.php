<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Module extends BaseModelWithUuid
{
    protected $fillable = [
        'description',
    ];

    public function permissions(): HasMany
    {
        return $this->hasMany(Permission::class, 'permission_uuid', 'uuid');
    }
}
