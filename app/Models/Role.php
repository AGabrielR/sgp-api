<?php

namespace App\Models;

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

    public function permission(): MorphToMany
    {
        return $this->morphToMany(Permission::class, 'role_permission');
    }
}
