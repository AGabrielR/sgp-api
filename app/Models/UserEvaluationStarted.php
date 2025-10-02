<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserEvaluationStarted extends BaseModel
{
	protected $table = 'user_evaluation_started';

    protected $fillable = [
		'user_uuid',
		'project_uuid',
    ];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_uuid', 'uuid');
    }
	
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_uuid', 'uuid');
    }
}