<?php

namespace App\Models;

use App\Domain\Enum\ProjectCategoryEnum;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Criterion extends BaseModel
{
    use SoftDeletes;

    protected $fillable = [
        'description',
        'required',
        'project_category_id',
    ];

    protected $casts = [
        'required'            => 'boolean',
        'project_category_id' => ProjectCategoryEnum::class,
    ];

    public function events(): BelongsToMany
    {
        return $this->belongsToMany(Event::class, 'criterion_event', 'criterion_id', 'event_uuid', 'id', 'uuid');
    }

    public function subCriteria(): HasMany
    {
        return $this->hasMany(SubCriterion::class, 'criterion_id', 'id');
    }
}