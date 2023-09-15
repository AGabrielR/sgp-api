<?php

namespace App\Models;

use App\Domain\Traits\UserStamps;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Evaluation extends BaseModelWithUuid
{
    use SoftDeletes, UserStamps;

    protected $fillable = [
        'criterion_id',
        'sub_criterion_id',
        'score',
        'active',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'active' => 'boolean',
        'score'  => 'decimal',
    ];

    public function criterion(): BelongsTo
    {
        return $this->belongsTo(Criterion::class, 'criterion_id', 'id');
    }

    public function subCriterion(): BelongsTo
    {
        return $this->belongsTo(SubCriterion::class, 'sub_criterion_id', 'id');
    }
}