<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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

    public function criteria(): BelongsToMany
    {
        return $this->belongsToMany(Criterion::class, 'criterion_event', 'event_uuid', 'criterion_id', 'uuid', 'id');
    }
}
