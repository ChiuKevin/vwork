<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ShiftChange extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'status',
        'type',
        'shop_id',
        'currnet_employee_id',
        'current_shift_id',
        'target_shift_id',
        'target_employee_id',
        'apply_time',
        'apply_remarks',
        'approved_at',
        'approved_by',
        'approved_remarks'
    ];
}
