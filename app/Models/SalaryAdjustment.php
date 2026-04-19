<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Constants\SalaryAdjustment as SalaryAdjustmentConstant;

class SalaryAdjustment extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'salary_type_id',
        'adjustment_type',
        'adjustment_value',
        'adjustment_unit',
        'adjustment_date',
        'remarks',
    ];

    protected $casts = [
    ];

    protected $appends = [
    ];

    // Accessors
    public function getAdjustmentTypeAttribute()
    {
        return SalaryAdjustmentConstant::ADJUSTMENT_TYPE_TEXT[$this->attributes['adjustment_type']] ?? null;
    }

    public function getAdjustmentUnitAttribute()
    {
        return SalaryAdjustmentConstant::UNIT_TEXT[$this->attributes['adjustment_unit']] ?? null;
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function salaryType()
    {
        return $this->belongsTo(SalaryType::class);
    }
}
