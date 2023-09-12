<?php

namespace App\Models;

class ProjectTeachingLevel extends BaseModel
{
    protected $table = 'project_teaching_level';
    
    public $timestamps = false;

    protected $fillable = [
        'description',
    ];
}