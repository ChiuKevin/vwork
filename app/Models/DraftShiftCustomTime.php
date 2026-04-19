<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class DraftShiftCustomTime extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'shop_id',
        'employee_id',
        'date',
        'start_time',
        'end_time'
    ];
}
