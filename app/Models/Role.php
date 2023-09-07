<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Role extends BaseModelWithUuid
{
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
