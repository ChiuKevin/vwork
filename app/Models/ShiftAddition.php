<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ShiftAddition extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'status',
        'type',
        'employee_id',
        'shift_id',
        'apply_time',
        'apply_remarks',
        'approved_at',
        'approved_by',
        'approved_remarks'
    ];
}
