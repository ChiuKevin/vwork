<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ShiftSwapInvitation extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'status',
        'shift_swap_id',
        'employee_id'
    ];
}
