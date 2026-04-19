<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Constants\EmployeeWorkDetail as EmployeeWorkDetailConstant;
use App\Constants\ShiftRule;

class EmployeeWorkDetail extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'employment_status',
        'grade_id',
        'position_id',
        'department_id',
        'supervisor_id',
        'work_phone_country_code',
        'work_phone',
        'work_email',
        'join_date',
        'probation_period',
        'probation_end_date',
        'unpaid_leave_start_date',
        'unpaid_leave_end_date',
        'notice_period',
        'resignation_effective_date',
        'resignation_reason',
        'long_service_award',
        'resignation_date',
        'resignation_payment_method',
        'contract_mode',
        'contract_sign_date',
        'contract_term',
        'contract_expiry_date',
        'employment_mode',
        'shift_mode',
        'special_shift_salary',
        'is_paid',
        'mpf_contribution_ratio',
        'salary_type',
        'basic_salary',
        'salary_rule_id',
        'salary_payment_method',
        'attendance_rule_id',
        'attendance_available_modes',
        'work_from_home',
        'work_from_home_address',
        'leave_rule_id',
        'shift_schedule_id',
        'remarks',
    ];

    protected $appends = [
        'employment_status_text',
        'probation_period_text',
        'notice_period_text',
        'resignation_reason_text',
        'long_service_award_text',
        'resignation_payment_method_text',
        'contract_mode_text',
        'contract_term_text',
        'employment_mode_text',
        'shift_mode_text',
        'special_shift_salary_text',
        'is_paid_text',
        'salary_type_text',
        'salary_payment_method_text',
        'work_from_home_text',
    ];

    // Accessors
    public function getEmploymentStatusTextAttribute()
    {
        return !is_null($this->employment_status) ? __('translations.employee_work_detail.employment_status.' . $this->employment_status ?? null) : null;
    }

    public function getEmploymentStatusAttribute()
    {
        return EmployeeWorkDetailConstant::STATUS_TEXT[$this->attributes['employment_status']] ?? null;
    }

    public function getProbationPeriodTextAttribute()
    {
        return !is_null($this->probation_period) ? __('translations.employee_work_detail.probation_period.' . $this->probation_period ?? null) : null;
    }

    public function getProbationPeriodAttribute()
    {
        return EmployeeWorkDetailConstant::PROBATION_PERIOD_TEXT[$this->attributes['probation_period']] ?? null;
    }

    public function getNoticePeriodTextAttribute()
    {
        return !is_null($this->notice_period) ? __('translations.employee_work_detail.notice_period.' . $this->notice_period ?? null) : null;
    }

    public function getNoticePeriodAttribute()
    {
        return EmployeeWorkDetailConstant::NOTICE_PERIOD_TEXT[$this->attributes['notice_period']] ?? null;
    }

    public function getResignationReasonTextAttribute()
    {
        return !is_null($this->resignation_reason) ? __('translations.employee_work_detail.resignation_reason.' . $this->resignation_reason ?? null) : null;
    }

    public function getResignationReasonAttribute()
    {
        return EmployeeWorkDetailConstant::RESIGNATION_REASON_TEXT[$this->attributes['resignation_reason']] ?? null;
    }

    public function getLongServiceAwardTextAttribute()
    {
        return !is_null($this->long_service_award) ? __('translations.employee_work_detail.long_service_award.' . $this->long_service_award ?? null) : null;
    }

    public function getLongServiceAwardAttribute()
    {
        return EmployeeWorkDetailConstant::LONG_SERVICE_AWARD_TEXT[$this->attributes['long_service_award']] ?? null;
    }

    public function getResignationPaymentMethodTextAttribute()
    {
        return !is_null($this->resignation_payment_method) ? __('translations.employee_work_detail.resignation_payment_method.' . $this->resignation_payment_method ?? null) : null;
    }

    public function getResignationPaymentMethodAttribute()
    {
        return EmployeeWorkDetailConstant::RESIGNATION_PAYMENT_METHOD_TEXT[$this->attributes['resignation_payment_method']] ?? null;
    }

    public function getContractModeTextAttribute()
    {
        return !is_null($this->contract_mode) ? __('translations.employee_work_detail.contract_mode.' . $this->contract_mode ?? null) : null;
    }

    public function getContractModeAttribute()
    {
        return EmployeeWorkDetailConstant::CONTRACT_MODE_TEXT[$this->attributes['contract_mode']] ?? null;
    }

    public function getContractTermTextAttribute()
    {
        return !is_null($this->contract_term) ? __('translations.employee_work_detail.contract_term.' . $this->contract_term ?? null) : null;
    }

    public function getContractTermAttribute()
    {
        return EmployeeWorkDetailConstant::CONTRACT_TERM_TEXT[$this->attributes['contract_term']] ?? null;
    }

    public function getEmploymentModeTextAttribute()
    {
        return !is_null($this->employment_mode) ? __('translations.shift_rule.employment_mode.' . $this->employment_mode ?? null) : null;
    }

    public function getEmploymentModeAttribute()
    {
        return ShiftRule::EMPLOYMENT_MODE_TEXT[$this->attributes['employment_mode']] ?? null;
    }

    public function getShiftModeTextAttribute()
    {
        return !is_null($this->shift_mode) ? __('translations.shift_rule.shift_mode.' . $this->shift_mode ?? null) : null;
    }

    public function getShiftModeAttribute()
    {
        return ShiftRule::SHIFT_MODE_TEXT[$this->attributes['shift_mode']] ?? null;
    }

    public function getSpecialShiftSalaryTextAttribute()
    {
        return !is_null($this->special_shift_salary) ? __('translations.employee_work_detail.special_shift_salary.' . $this->special_shift_salary ?? null) : null;
    }

    public function getSpecialShiftSalaryAttribute()
    {
        return EmployeeWorkDetailConstant::SPECIAL_SHIFT_SALARY_TEXT[$this->attributes['special_shift_salary']] ?? null;
    }

    public function getIsPaidTextAttribute()
    {
        return !is_null($this->is_paid) ? __('translations.employee_work_detail.is_paid.' . $this->is_paid ?? null) : null;
    }

    public function getIsPaidAttribute()
    {
        return EmployeeWorkDetailConstant::IS_PAID_TEXT[$this->attributes['is_paid']] ?? null;
    }

    public function getSalaryTypeTextAttribute()
    {
        return !is_null($this->salary_type) ? __('translations.employee_work_detail.salary_type.' . $this->salary_type ?? null) : null;
    }

    public function getSalaryTypeAttribute()
    {
        return EmployeeWorkDetailConstant::SALARY_TYPE_TEXT[$this->attributes['salary_type']] ?? null;
    }

    public function getSalaryPaymentMethodTextAttribute()
    {
        return !is_null($this->salary_payment_method) ? __('translations.employee_work_detail.salary_payment_method.' . $this->salary_payment_method ?? null) : null;
    }

    public function getSalaryPaymentMethodAttribute()
    {
        return EmployeeWorkDetailConstant::SALARY_PAYMENT_METHOD_TEXT[$this->attributes['salary_payment_method']] ?? null;
    }

    public function getWorkFromHomeTextAttribute()
    {
        return !is_null($this->work_from_home) ? __('translations.employee_work_detail.work_from_home.' . $this->work_from_home ?? null) : null;
    }

    public function getWorkFromHomeAttribute()
    {
        return EmployeeWorkDetailConstant::WORK_FROM_HOME_TEXT[$this->attributes['work_from_home']] ?? null;
    }

    /**
     * Get the employee that owns the work detail.
     */
    public function employee()
    {
        return $this->belongsTo('App\Models\Employee');
    }

    /**
     * Get the grade that owns the work detail.
     */
    public function grade()
    {
        return $this->belongsTo('App\Models\Grade');
    }

    /**
     * Get the position that owns the work detail.
     */
    public function position()
    {
        return $this->belongsTo('App\Models\Position');
    }

    /**
     * Get the department that owns the work detail.
     */
    public function department()
    {
        return $this->belongsTo('App\Models\Department');
    }

    public function supervisor()
    {
        return $this->belongsTo('App\Models\Employee');
    }

    public function salaryRule()
    {
        return $this->belongsTo(SalaryRule::class);
    }

    public function attendanceRule()
    {
        return $this->belongsTo(AttendanceRule::class);
    }

    public function leaveRule()
    {
        return $this->belongsTo(LeaveRule::class);
    }
}
