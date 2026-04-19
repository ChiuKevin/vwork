<?php

namespace App\Models;

use App\Constants\General;
use App\Constants\HongKongLeave;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeHongKongLeave extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'leave_hk_date',
        'post_departure_address',
        'employer_pays_salary_tax',
        'deduction_under_tax_term',
        'estimated_amount',
        'non_deduction_reason',
        'leaving_reason',
        'leaving_reason_other_remarks',
        'will_return_to_hk',
        'estimated_return_date',
        'has_unexercised_share_options',
        'unexercised_share_count',
        'share_option_granted_date',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'leave_hk_date',
        'estimated_return_date',
        'share_option_granted_date',
    ];

    protected $appends = [
        'employer_pays_salary_tax_text',
        'deduction_under_tax_term_text',
        'leaving_reason_text',
        'will_return_to_hk_text',
        'has_unexercised_share_options_text',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function getEmployerPaysSalaryTaxTextAttribute()
    {
        return !is_null($this->employer_pays_salary_tax) ? __('translations.general.' . ($this->employer_pays_salary_tax) ?? null) : null;
    }

    public function getEmployerPaysSalaryTaxAttribute()
    {
        return General::YES_OR_NO_TEXT[$this->attributes['employer_pays_salary_tax']] ?? null;
    }

    public function getDeductionUnderTaxTermTextAttribute()
    {
        return !is_null($this->deduction_under_tax_term) ? __('translations.general.' . ($this->deduction_under_tax_term) ?? null) : null;
    }

    public function getDeductionUnderTaxTermAttribute()
    {
        return General::YES_OR_NO_TEXT[$this->attributes['deduction_under_tax_term']] ?? null;
    }

    public function getLeavingReasonTextAttribute()
    {
        return !is_null($this->leaving_reason) ? __('translations.hong_kong_leave.reason.' . ($this->leaving_reason) ?? null) : null;
    }

    public function getLeavingReasonAttribute()
    {
        return HongKongLeave::REASON_TEXT[$this->attributes['leaving_reason']] ?? null;
    }

    public function getWillReturnToHkTextAttribute()
    {
        return !is_null($this->will_return_to_hk) ? __('translations.general.' . ($this->will_return_to_hk) ?? null) : null;
    }

    public function getWillReturnToHkAttribute()
    {
        return General::YES_OR_NO_TEXT[$this->attributes['will_return_to_hk']] ?? null;
    }

    public function getHasUnexercisedShareOptionsTextAttribute()
    {
        return !is_null($this->has_unexercised_share_options) ? __('translations.general.' . ($this->has_unexercised_share_options) ?? null) : null;
    }

    public function getHasUnexercisedShareOptionsAttribute()
    {
        return General::YES_OR_NO_TEXT[$this->attributes['has_unexercised_share_options']] ?? null;
    }
}
