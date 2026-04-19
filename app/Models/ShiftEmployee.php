<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class ShiftEmployee extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'shift_id',
        'employee_id',
        'last_shift_id'
    ];
}
