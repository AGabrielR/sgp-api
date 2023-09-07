<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Module extends BaseModel
{
    protected $primaryKey = 'id';

    protected $fillable = [
        'id',
        'description',
        'searchable',
    ];

    public function permissions(): HasMany
    {
        return $this->hasMany(Permission::class, 'module_id', 'id');
    }
}
