<?php

namespace App\Models;

use App\Constants\EmployeeWorkDetail as EmployeeWorkDetailConstant;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SalaryRecord extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'payroll_date',
        'basic_salary',
        'bonus',
        'total_allowance',
        'net_salary',
        'payment_method',
        'employee_id',
        'company_id'
    ];

    protected $appends = [
        'payment_method_text',
    ];

    public function getPaymentMethodTextAttribute()
    {
        return !is_null($this->payment_method) ? __('translations.employee_work_detail.salary_payment_method.' . $this->payment_method ?? null) : null;
    }

    public function getPaymentMethodAttribute()
    {
        return EmployeeWorkDetailConstant::SALARY_PAYMENT_METHOD_TEXT[$this->attributes['payment_method']] ?? null;
    }

    protected static function boot()
    {
        parent::boot();
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function approval()
    {
        return $this->hasOne(Approval::class, 'related_id', 'id')
            ->where('type', \App\Constants\Approval::TYPE_SALARY);
    }
}
