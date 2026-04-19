<?php

namespace App\Models;

class PasswordResetToken extends BaseModel
{
    protected $fillable = [
        'email',
        'token',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];
}
