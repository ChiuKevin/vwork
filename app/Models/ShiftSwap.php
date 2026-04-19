<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ShiftSwap extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'status',
        'type',
        'shop_id',
        'current_shift_id',
        'current_employee_id',
        'target_shift_id',
        'target_employee_id',
        'apply_time',
        'apply_remarks',
        'approved_at',
        'approved_by',
        'approved_remarks'
    ];
}
