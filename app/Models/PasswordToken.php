<?php

namespace App\Models;

class PasswordToken extends BaseModel
{
    protected $primaryKey = 'email';
    public    $timestamps = false;
    protected $table      = 'password_reset_tokens';

    protected $fillable = [
        'email',
        'token',
        'created_at',
    ];


    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->created_at = $model->freshTimestamp();
        });
    }

}