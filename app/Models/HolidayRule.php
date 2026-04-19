<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Constants\HolidayRule as HolidayRuleConstant;
use Illuminate\Validation\ValidationException;

class HolidayRule extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'name',
        'status',
        'type',
        'self_applicable',
        'applicable_gender',
        'calculation_method',
        'min_days',
        'max_days',
        'eligibility_days',
        'apply_before_days',
        'include_non_working_days',
        'carryover_days',
        'allow_over_request',
        'company_id',
        'calculation_details',
    ];

    protected $casts = [
        'calculation_details' => 'array',
    ];

    protected $appends = [
        'status_text',
        'status_value',
        'type_text',
        'type_value',
        'self_applicable_text',
        'self_applicable_value',
        'applicable_gender_text',
        'applicable_gender_value',
        'calculation_method_text',
        'calculation_method_value',
        'include_non_working_days_text',
        'include_non_working_days_value',
        'allow_over_request_text',
        'allow_over_request_value',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            if (!$model->validateCalculationDetails($model->calculation_details)) {
                throw ValidationException::withMessages(['calculation_details' => 'Invalid calculation details']);
            }
        });
    }

    public function validateCalculationDetails($details)
    {
        switch ($this->calculation_method) {
            case \App\Constants\HolidayRule::CALCULATION_METHOD_SENIORITY: // 按年資調整假期
                if (isset($details['years_of_service']) && is_array($details['years_of_service'])) {
                    foreach ($details['years_of_service'] as $yos) {
                        if (!isset($yos['years']) || !isset($yos['days'])) {
                            return false;
                        }
                    }
                } else {
                    return false;
                }
                break;

            case \App\Constants\HolidayRule::CALCULATION_METHOD_FIXED_ANNUAL: // 按年或月固定配額假期
                if (!isset($details['total_days']) || !is_numeric($details['total_days'])) {
                    return false;
                }
                if (!isset($details['frequency']) || !in_array($details['frequency'], ['monthly', 'annual'])) {
                    return false;
                }
                break;

            case \App\Constants\HolidayRule::CALCULATION_METHOD_ONE_TIME: // 一次性假期
                if (!isset($details['total_days']) || !is_numeric($details['total_days'])) {
                    return false;
                }
                break;

            case \App\Constants\HolidayRule::CALCULATION_METHOD_UNLIMITED: // 無上限假期
                if (!isset($details['unlimited']) || !is_bool($details['unlimited'])) {
                    return false;
                }
                break;

            case \App\Constants\HolidayRule::CALCULATION_METHOD_CONTINUOUS_SICK_LEAVE: // 連續性病假
                if (!isset($details['continuous_sick_leave']) || !is_bool($details['continuous_sick_leave'])) {
                    return false;
                }
                break;

            default:
                return false;
        }

        return true;
    }

    // Accessors
    public function getStatusTextAttribute()
    {
        return !is_null($this->status) ? __('translations.holiday_rule.status.' . HolidayRuleConstant::STATUS_TEXT[$this->status] ?? null) : null;
    }

    public function getStatusValueAttribute()
    {
        return !is_null($this->status) ? HolidayRuleConstant::STATUS_TEXT[$this->status] ?? null : null;
    }

    public function getTypeTextAttribute()
    {
        return !is_null($this->type) ? __('translations.holiday_rule.type.' . HolidayRuleConstant::TYPE_TEXT[$this->type] ?? null) : null;
    }

    public function getTypeValueAttribute()
    {
        return !is_null($this->type) ? HolidayRuleConstant::TYPE_TEXT[$this->type] ?? null : null;
    }

    public function getSelfApplicableTextAttribute()
    {
        return !is_null($this->self_applicable) ? __('translations.holiday_rule.self_applicable.' . HolidayRuleConstant::SELF_APPLICABLE_TEXT[$this->self_applicable] ?? null) : null;
    }

    public function getSelfApplicableValueAttribute()
    {
        return !is_null($this->self_applicable) ? HolidayRuleConstant::SELF_APPLICABLE_TEXT[$this->self_applicable] ?? null : null;
    }

    public function getApplicableGenderTextAttribute()
    {
        return !is_null($this->applicable_gender) ? __('translations.holiday_rule.applicable_gender.' . HolidayRuleConstant::APPLICABLE_GENDER_TEXT[$this->applicable_gender] ?? null) : null;
    }

    public function getApplicableGenderValueAttribute()
    {
        return !is_null($this->applicable_gender) ? HolidayRuleConstant::APPLICABLE_GENDER_TEXT[$this->applicable_gender] ?? null : null;
    }

    public function getCalculationMethodTextAttribute()
    {
        return !is_null($this->calculation_method) ? __('translations.holiday_rule.calculation_method.' . HolidayRuleConstant::CALCULATION_METHOD_TEXT[$this->calculation_method] ?? null) : null;
    }

    public function getCalculationMethodValueAttribute()
    {
        return !is_null($this->calculation_method) ? HolidayRuleConstant::CALCULATION_METHOD_TEXT[$this->calculation_method] ?? null : null;
    }

    public function getIncludeNonWorkingDaysTextAttribute()
    {
        return !is_null($this->include_non_working_days) ? __('translations.holiday_rule.include_non_working_days.' . HolidayRuleConstant::INCLUDE_NON_WORKING_DAYS_TEXT[$this->include_non_working_days] ?? null) : null;
    }

    public function getIncludeNonWorkingDaysValueAttribute()
    {
        return !is_null($this->include_non_working_days) ? HolidayRuleConstant::INCLUDE_NON_WORKING_DAYS_TEXT[$this->include_non_working_days] ?? null : null;
    }

    public function getAllowOverRequestTextAttribute()
    {
        return !is_null($this->allow_over_request) ? __('translations.holiday_rule.allow_over_request.' . HolidayRuleConstant::ALLOW_OVER_REQUEST_TEXT[$this->allow_over_request] ?? null) : null;
    }

    public function getAllowOverRequestValueAttribute()
    {
        return !is_null($this->allow_over_request) ? HolidayRuleConstant::ALLOW_OVER_REQUEST_TEXT[$this->allow_over_request] ?? null : null;
    }

    // Relationships
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
