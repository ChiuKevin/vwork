<?php

namespace App\Models;

use App\Constants\General;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeTaxInfo extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'has_provided_accommodation',
        'address',
        'accommodation_type',
        'employer_rent_to_landlord',
        'employee_rent_to_landlord',
        'employer_reimburse_employee_rent',
        'employee_rent_to_employer',
        'income_paid_by_non_hk_company',
        'non_hk_company_name',
        'non_hk_company_address',
        'amount_if_known',
        'share_option_before_employment',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $appends = [
        'has_provided_accommodation_text',
        'income_paid_by_non_hk_company_text',
        'share_option_before_employment_text',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function getHasProvidedAccommodationTextAttribute()
    {
        return !is_null($this->has_provided_accommodation) ? __('translations.general.' . $this->has_provided_accommodation ?? null) : null;
    }

    public function getHasProvidedAccommodationAttribute()
    {
        return General::YES_OR_NO_TEXT[$this->attributes['has_provided_accommodation']] ?? null;
    }

    public function getIncomePaidByNonHkCompanyTextAttribute()
    {
        return !is_null($this->income_paid_by_non_hk_company) ? __('translations.general.' . $this->income_paid_by_non_hk_company ?? null) : null;
    }

    public function getIncomePaidByNonHkCompanyAttribute()
    {
        return General::YES_OR_NO_TEXT[$this->attributes['income_paid_by_non_hk_company']] ?? null;
    }

    public function getShareOptionBeforeEmploymentTextAttribute()
    {
        return !is_null($this->share_option_before_employment) ? __('translations.general.' . $this->share_option_before_employment ?? null) : null;
    }

    public function getShareOptionBeforeEmploymentAttribute()
    {
        return General::YES_OR_NO_TEXT[$this->attributes['share_option_before_employment']] ?? null;
    }

    public function shareOptionFiles()
    {
        return $this->hasMany(File::class, 'fileable_id')->where('fileable_type', \App\Constants\File::FILEABLE_TYPE_EMPLOYEE_SHARE_OPTION_FILE);
    }
}
