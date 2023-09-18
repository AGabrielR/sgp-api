<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubCriterion extends BaseModel
{
    protected $fillable = [
        'criterion_id',
        'question',
        'active',
        'required',
    ];

    protected $casts = [
        'active' => 'bool',
        'required' => 'bool',
    ];

    public function criterion(): BelongsTo
    {
        return $this->belongsTo(Criterion::class, 'criterion_id', 'id');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'sub_criterion_id', 'id');
    }
}