<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Constants\SalaryType as SalaryTypeConstant;

class SalaryType extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'category',
        'nature',
        'calculation_method',
        'calculation_amount',
        'calculation_unit',
        'calculation_percentage',
        'regular_payment',
        'payment_cycle',
        'payment_cycle_month',
        'qualification_effective_time',
        'qualification_effective_quantity',
        'qualification_effective_unit',
        'additional_qualification',
        'remarks',
        'desc',
        'company_id',
    ];

    protected $casts = [
    ];

    protected $appends = [
        'category_text',
        'nature_text',
        'calculation_method_text',
        'calculation_unit_text',
        'regular_payment_text',
        'payment_cycle_text',
        'payment_cycle_month_text',
        'qualification_effective_time_text',
        'qualification_effective_unit_text',
        'additional_qualification_text',
    ];

    // Accessors
    public function getCategoryTextAttribute()
    {
        return !is_null($this->category) ? __('translations.salary_type.category.' . $this->category ?? null) : null;
    }

    public function getCategoryAttribute()
    {
        return SalaryTypeConstant::CATEGORY_TEXT[$this->attributes['category']] ?? null;
    }

    public function getNatureTextAttribute()
    {
        return !is_null($this->nature) ? __('translations.salary_type.nature.' . $this->nature ?? null) : null;
    }

    public function getNatureAttribute()
    {
        return SalaryTypeConstant::NATURE_TEXT[$this->attributes['nature']] ?? null;
    }

    public function getCalculationMethodTextAttribute()
    {
        return !is_null($this->calculation_method) ? __('translations.salary_type.calculation_method.' . $this->calculation_method ?? null) : null;
    }

    public function getCalculationMethodAttribute()
    {
        return SalaryTypeConstant::CALCULATION_METHOD_TEXT[$this->attributes['calculation_method']] ?? null;
    }

    public function getCalculationUnitTextAttribute()
    {
        return !is_null($this->calculation_unit) ? __('translations.salary_type.calculation_unit.' . $this->calculation_unit ?? null) : null;
    }

    public function getCalculationUnitAttribute()
    {
        return SalaryTypeConstant::CALCULATION_UNIT_TEXT[$this->attributes['calculation_unit']] ?? null;
    }

    public function getRegularPaymentTextAttribute()
    {
        return !is_null($this->regular_payment) ? __('translations.general.' . $this->regular_payment ?? null) : null;
    }

    public function getRegularPaymentAttribute()
    {
        return SalaryTypeConstant::REGULAR_PAYMENT_TEXT[$this->attributes['regular_payment']] ?? null;
    }

    public function getPaymentCycleTextAttribute()
    {
        return !is_null($this->payment_cycle) ? __('translations.salary_type.payment_cycle.' . $this->payment_cycle ?? null) : null;
    }

    public function getPaymentCycleAttribute()
    {
        return SalaryTypeConstant::PAYMENT_CYCLE_TEXT[$this->attributes['payment_cycle']] ?? null;
    }

    public function getPaymentCycleMonthTextAttribute()
    {
        return !is_null($this->payment_cycle_month) ? __('translations.general.month.' . $this->payment_cycle_month ?? null) : null;
    }

    public function getPaymentCycleMonthAttribute()
    {
        return SalaryTypeConstant::PAYMENT_CYCLE_MONTH_TEXT[$this->attributes['payment_cycle_month']] ?? null;
    }

    public function getQualificationEffectiveTimeTextAttribute()
    {
        return !is_null($this->qualification_effective_time) ? __('translations.salary_type.qualification_effective_time.' . $this->qualification_effective_time ?? null) : null;
    }

    public function getQualificationEffectiveTimeAttribute()
    {
        return SalaryTypeConstant::QUALIFICATION_EFFECTIVE_TIME_TEXT[$this->attributes['qualification_effective_time']] ?? null;
    }

    public function getQualificationEffectiveUnitTextAttribute()
    {
        return !is_null($this->qualification_effective_unit) ? __('translations.salary_type.qualification_effective_unit.' . $this->qualification_effective_unit ?? null) : null;
    }

    public function getQualificationEffectiveUnitAttribute()
    {
        return SalaryTypeConstant::QUALIFICATION_EFFECTIVE_UNIT_TEXT[$this->attributes['qualification_effective_unit']] ?? null;
    }

    public function getAdditionalQualificationTextAttribute()
    {
        return !is_null($this->additional_qualification) ? __('translations.salary_type.additional_qualification.' . $this->additional_qualification ?? null) : null;
    }

    public function getAdditionalQualificationAttribute()
    {
        return SalaryTypeConstant::ADDITIONAL_QUALIFICATION_TEXT[$this->attributes['additional_qualification']] ?? null;
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
