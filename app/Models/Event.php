<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends BaseModelWithUuid
{
    protected $fillable = [
        'description',
        'initial_date',
        'final_date',
    ];

    protected $casts = [
        'initial_date'    => 'datetime',
        'final_date_date' => 'datetime',
    ];
}
