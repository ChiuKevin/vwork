<?php

namespace App\Models;

use App\Constants\SalaryType as SalaryTypeConstant;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeAllowance extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'amount',
        'payment_cycle',
        'salary_type_id',
        'employee_id',
        'company_id',
    ];

    protected $appends = [
        'payment_cycle_text',
    ];

    public function getPaymentCycleTextAttribute()
    {
        return !is_null($this->payment_cycle) ? __('translations.salary_type.payment_cycle.' . $this->payment_cycle ?? null) : null;
    }

    public function getPaymentCycleAttribute()
    {
        return SalaryTypeConstant::PAYMENT_CYCLE_TEXT[$this->attributes['payment_cycle']] ?? null;
    }

    public function salaryType()
    {
        return $this->belongsTo(SalaryType::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
