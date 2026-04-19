<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ShiftRuleShiftTime extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'shift_rule_id',
        'shift_time_id'
    ];
}
