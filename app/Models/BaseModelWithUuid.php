<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;

class BaseModelWithUuid extends BaseModel
{
    use HasUuids;

    protected $primaryKey = 'uuid';
}
