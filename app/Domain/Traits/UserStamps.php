<?php

namespace App\Domain\Traits;

trait UserStamps
{
    public static function boot()
    {
        parent::boot();
        self::bootUserStamps();
    }

    public static function bootUserStamps(): void
    {
        // updating created_by and updated_by when model is created
        static::creating(function ($model) {
            if (!auth()->user()?->uuid) {
                return;
            }
            if (self::CREATED_AT && ! $model->isDirty('created_by')) {
                $model->created_by = auth()->user()->uuid;
            }
        });

        // updating updated_by when model is updated
        static::updating(function ($model) {
            if (!auth()->user()?->uuid) {
                return;
            }
            if (self::UPDATED_AT && ! $model->isDirty('updated_by')) {
                $model->updated_by = auth()->user()->uuid;
            }
        });

        static::deleted(function ($model) {
            if (!auth()->user()?->uuid) {
                return;
            }
            if (! $model->isDirty('deleted_by')) {
                $model->deleted_by = auth()->user()->uuid;
                $model->save();
            }
        });
    }
}