<?php

namespace App\Models;

use App\Domain\Enum\KnowledgeAreasEnum;
use App\Domain\Enum\ProjectCategoryEnum;
use App\Domain\Enum\ProjectTeachingLevelEnum;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends BaseModelWithUuid
{
    use SoftDeletes;

    protected $fillable = [
        'project_code',
        'title',
        'institution',
        'advisor_professor_uuid',
        'co_advisor_professor_uuid',
        'students_name',
        'location',
        'event_uuid',
        'knowledge_area_id',
        'project_teaching_level_id',
        'project_category_id',
        'average_score',
        'evaluations_quantity',
    ];

    protected $casts = [
        'students_name'             => 'json',
        'knowledge_area_id'         => KnowledgeAreasEnum::class,
        'project_teaching_level_id' => ProjectTeachingLevelEnum::class,
        'project_category_id'       => ProjectCategoryEnum::class,
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_uuid', 'uuid');
    }

    public function advisorProfessor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'advisor_professor_uuid', 'uuid');
    }

    public function coAdvisorProfessor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'co_advisor_professor_uuid', 'uuid');
    }

    public function knowledgeArea(): BelongsTo
    {
        return $this->belongsTo(KnowledgeArea::class, 'knowledge_area_id', 'id');
    }

    public function teachingLevel(): BelongsTo
    {
        return $this->belongsTo(ProjectTeachingLevel::class, 'project_teaching_level_id', 'id');
    }

    public function projectCategory(): BelongsTo
    {
        return $this->belongsTo(ProjectCategory::class, 'project_category_id', 'id');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'project_uuid', 'uuid');
    }
}