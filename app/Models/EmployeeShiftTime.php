<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeShiftTime extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'shift_time_id',
    ];

    public function employee()
    {
        return $this->belongsTo('App\Models\Employee');
    }

    public function shiftTime()
    {
        return $this->belongsTo('App\Models\shiftTime');
    }
}
