<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class DraftShift extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'shop_id',
        'shift_rule_time_id',
        'date',
    ];

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function draftShiftEmployees()
    {
        return $this->belongsToMany(
            Employee::class,
            'draft_shift_employees',
            'draft_shift_id',
            'employee_id'
        );
    }
}
