<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class KnowledgeArea extends BaseModel
{
    public $timestamps = false;

    protected $fillable = [
        'prefix',
        'description',
    ];

    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'event_knowledge_areas', 'events_uuid', 'uuid', 'knowledge_area_id', 'id');
    }
}