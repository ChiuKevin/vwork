<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class FailedJob extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'connection',
        'queue',
        'payload',
        'exception',
    ];

    protected $casts = [
        'failed_at' => 'datetime',
    ];


}
