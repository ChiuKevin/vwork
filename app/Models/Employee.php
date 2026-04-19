<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Constants\Employee as EmployeeConstant;
use App\Constants\General as GeneralConstant;

class Employee extends BaseModel
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'company_id',
        'status',
        'type',
        'is_primary_employer',
        'code',
        'nickname',
        'last_name_zh',
        'first_name_zh',
        'last_name_en',
        'first_name_en',
        'gender',
        'salutation',
        'birth_date',
        'birth_place',
        'identity',
        'identity_number',
        'passport_issue_place',
        'address_zh',
        'address_en',
        'contact_address_zh',
        'contact_address_en',
        'phone_country_code',
        'phone',
        'personal_email',
        'marital_status',
        'spouse_last_name_zh',
        'spouse_first_name_zh',
        'spouse_last_name_en',
        'spouse_first_name_en',
        'spouse_identity',
        'spouse_identity_number',
        'spouse_passport_issue_place',
        'remarks',
    ];

    protected $appends = [
        'status_text',
        'type_text',
        'is_primary_employer_text',
        'gender_text',
        'salutation_text',
        'birth_place_text',
        'identity_text',
        'marital_status_text',
        'spouse_identity_text',
    ];

    // Accessors
    public function getStatusTextAttribute()
    {
        if ($this->relationLoaded('workDetail') && $this->workDetail) {
            return !is_null($this->status) ? __('translations.employee.status.' . $this->status ?? null) : null;
        }

        return !is_null($this->status) ? __('translations.general.status.' . $this->status ?? null) : null;
    }

    public function getStatusAttribute()
    {
        if ($this->relationLoaded('workDetail') && $this->workDetail) {
            if ($this->workDetail->employment_status === 'active') {
                if (!empty($this->workDetail->resignation_effective_date) && now()->lt($this->workDetail->resignation_effective_date)) {
                    return 'resigning'; // 離職中
                } elseif (!empty($this->workDetail->probation_end_date) && now()->lt($this->workDetail->probation_end_date)) {
                    return 'probation'; // 試用期
                }
            }

            return $this->workDetail->employment_status ?? null;
        }

        return EmployeeConstant::STATUS_TEXT[$this->attributes['status']] ?? null;
    }

    public function getTypeTextAttribute()
    {
        return !is_null($this->type) ? __('translations.employee.type.' . $this->type ?? null) : null;
    }

    public function getTypeAttribute()
    {
        return EmployeeConstant::TYPE_TEXT[$this->attributes['type']] ?? null;
    }

    public function getIsPrimaryEmployerTextAttribute()
    {
        return !is_null($this->is_primary_employer) ? __('translations.general.' . $this->is_primary_employer ?? null) : null;
    }

    public function getIsPrimaryEmployerAttribute()
    {
        return GeneralConstant::YES_OR_NO_TEXT[$this->attributes['is_primary_employer']] ?? null;
    }

    public function getGenderTextAttribute()
    {
        return !is_null($this->gender) ? __('translations.employee.gender.' . $this->gender ?? null) : null;
    }

    public function getGenderAttribute()
    {
        return EmployeeConstant::GENDER_TEXT[$this->attributes['gender']] ?? null;
    }

    public function getSalutationTextAttribute()
    {
        return !is_null($this->salutation) ? __('translations.employee.salutation.' . $this->salutation ?? null) : null;
    }

    public function getSalutationAttribute()
    {
        return EmployeeConstant::SALUTATION_TEXT[$this->attributes['salutation']] ?? null;
    }

    public function getBirthPlaceTextAttribute()
    {
        return !is_null($this->birth_place) ? __('translations.employee.birth_place.' . $this->birth_place ?? null) : null;
    }

    public function getBirthPlaceAttribute()
    {
        return EmployeeConstant::BIRTH_PLACE_TEXT[$this->attributes['birth_place']] ?? null;
    }

    public function getIdentityTextAttribute()
    {
        return !is_null($this->identity) ? __('translations.employee.identity.' . $this->identity ?? null) : null;
    }

    public function getIdentityAttribute()
    {
        return EmployeeConstant::IDENTITY_TEXT[$this->attributes['identity']] ?? null;
    }

    public function getMaritalStatusTextAttribute()
    {
        return !is_null($this->marital_status) ? __('translations.employee.marital_status.' . $this->marital_status ?? null) : null;
    }

    public function getMaritalStatusAttribute()
    {
        return EmployeeConstant::MARITAL_STATUS_TEXT[$this->attributes['marital_status']] ?? null;
    }

    public function getSpouseIdentityTextAttribute()
    {
        return !is_null($this->spouse_identity) ? __('translations.employee.identity.' . $this->spouse_identity ?? null) : null;
    }

    public function getSpouseIdentityAttribute()
    {
        return EmployeeConstant::IDENTITY_TEXT[$this->attributes['spouse_identity']] ?? null;
    }

    // Scopes
    public function scopeIsStatus($query, $statusText)
    {
        if (is_array($statusText)) {
            $status = collect($statusText)->map(function ($text) {
                return EmployeeConstant::STATUS[$text];
            })->toArray();

            return $query->whereIn('status', $status);
        }

        return $query->where('status', EmployeeConstant::STATUS[$statusText]);
    }

    public function scopeIsType($query, $typeText)
    {
        if (is_array($typeText)) {
            $types = collect($typeText)->map(function ($text) {
                return EmployeeConstant::TYPE[$text];
            })->toArray();

            return $query->whereIn('type', $types);
        }

        return $query->where('type', EmployeeConstant::TYPE[$typeText]);
    }

    public function scopeIsGender($query, $genderText)
    {
        if (is_array($genderText)) {
            $genders = collect($genderText)->map(function ($text) {
                return EmployeeConstant::GENDER[$text];
            })->toArray();

            return $query->whereIn('gender', $genders);
        }

        return $query->where('gender', EmployeeConstant::GENDER[$genderText]);
    }

    public function scopeIsSalutation($query, $salutationText)
    {
        if (is_array($salutationText)) {
            $salutations = collect($salutationText)->map(function ($text) {
                return EmployeeConstant::SALUTATION[$text];
            })->toArray();

            return $query->whereIn('salutation', $salutations);
        }

        return $query->where('salutation', EmployeeConstant::SALUTATION[$salutationText]);
    }

    public function scopeIsBirthPlace($query, $birthPlaceText)
    {
        if (is_array($birthPlaceText)) {
            $birthPlaces = collect($birthPlaceText)->map(function ($text) {
                return EmployeeConstant::BIRTH_PLACE[$text];
            })->toArray();

            return $query->whereIn('birth_place', $birthPlaces);
        }

        return $query->where('birth_place', EmployeeConstant::BIRTH_PLACE[$birthPlaceText]);
    }

    public function scopeIsIdentity($query, $identityText)
    {
        if (is_array($identityText)) {
            $identities = collect($identityText)->map(function ($text) {
                return EmployeeConstant::IDENTITY[$text];
            })->toArray();

            return $query->whereIn('identity', $identities);
        }

        return $query->where('identity', EmployeeConstant::IDENTITY[$identityText]);
    }

    public function scopeIsMaritalStatus($query, $maritalStatusText)
    {
        if (is_array($maritalStatusText)) {
            $maritalStatuses = collect($maritalStatusText)->map(function ($text) {
                return EmployeeConstant::MARITAL_STATUS[$text];
            })->toArray();

            return $query->whereIn('marital_status', $maritalStatuses);
        }

        return $query->where('marital_status', EmployeeConstant::MARITAL_STATUS[$maritalStatusText]);
    }

    public function workLocations(): HasManyThrough
    {
        return $this->hasManyThrough(
            Shop::class,
            EmployeeWorkLocation::class,
            'employee_id', // EmployeeWorkLocation 的外鍵
            'id', // Shop 的外鍵
            'id', // Employee 的主鍵
            'shop_id' // EmployeeWorkDetail 指向 Shop 的外鍵
        );
    }

    public function workDetail()
    {
        return $this->hasOne('App\Models\EmployeeWorkDetail');
    }

    public function employeeSelections()
    {
        return $this->hasMany('App\Models\EmployeeSelection');
    }

    public function banks()
    {
        return $this->hasMany(BankInfo::class, 'related_id')->where('type', \App\Constants\BankInfo::TYPE_EMPLOYEE);
    }

    public function employerBanks()
    {
        return $this->hasMany(BankInfo::class, 'related_id')->where('type', \App\Constants\BankInfo::TYPE_EMPLOYER);
    }

    public function emergencyContacts()
    {
        return $this->hasMany(EmployeeEmergencyContact::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function department(): HasOneThrough
    {
        return $this->hasOneThrough(
            Department::class,
            EmployeeWorkDetail::class,
            'employee_id', // EmployeeWorkDetail 的外鍵
            'id', // Department 的外鍵
            'id', // Employee 的主鍵
            'department_id' // EmployeeWorkDetail 指向 Department 的外鍵
        );
    }

    public function position(): HasOneThrough
    {
        return $this->hasOneThrough(
            Position::class,
            EmployeeWorkDetail::class,
            'employee_id', // EmployeeWorkDetail 的外鍵
            'id', // Position 的外鍵
            'id', // Employee 的主鍵
            'position_id' // EmployeeWorkDetail 指向 Position 的外鍵
        );
    }

    public function grade(): HasOneThrough
    {
        return $this->hasOneThrough(
            Grade::class,
            EmployeeWorkDetail::class,
            'employee_id', // EmployeeWorkDetail 的外鍵
            'id', // Grade 的外鍵
            'id', // Employee 的主鍵
            'grade_id' // EmployeeWorkDetail 指向 Grade 的外鍵
        );
    }

    public function primaryWorkLocation(): HasOneThrough
    {
        return $this->hasOneThrough(
            Shop::class,
            EmployeeWorkLocation::class,
            'employee_id', // EmployeeWorkLocation 的外鍵
            'id', // Shop 的外鍵
            'id', // Employee 的主鍵
            'shop_id' // EmployeeWorkDetail 指向 Shop 的外鍵
        )->where('employee_work_locations.is_primary', 1);
    }

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function shifts()
    {
        return $this->hasMany(Shift::class);
    }

    public function shiftTimes()
    {
        return $this->belongsToMany(
            ShiftTime::class,
            'employee_shift_times',
            'employee_id',
            'shift_time_id'
        );
    }

    public function leaveRecords()
    {
        return $this->hasMany(LeaveRecord::class);
    }

    public function salaryRecords()
    {
        return $this->hasMany(SalaryRecord::class);
    }

    public function attendanceRecords()
    {
        return $this->hasMany(AttendanceRecord::class)->where('latest_attendance_id', 0);
    }

    public function expenseRecords()
    {
        return $this->hasMany(ExpenseRecord::class);
    }

    public function employerAvatar()
    {
        return $this->hasOne(File::class, 'fileable_id')->where('fileable_type', \App\Constants\File::FILEABLE_TYPE_EMPLOYER_PICS);
    }

    public function employeeAvatar()
    {
        return $this->hasOne(File::class, 'fileable_id')->where('fileable_type', \App\Constants\File::FILEABLE_TYPE_EMPLOYEE_PICS);
    }

    public function employerIdentityFiles()
    {
        return $this->hasMany(File::class, 'fileable_id')->where('fileable_type', \App\Constants\File::FILEABLE_TYPE_EMPLOYER_IDENTITY_FILE);
    }

    public function employeeIdentityFiles()
    {
        return $this->hasMany(File::class, 'fileable_id')->where('fileable_type', \App\Constants\File::FILEABLE_TYPE_EMPLOYEE_IDENTITY_FILE);
    }

    public function employerFiles()
    {
        return $this->hasMany(File::class, 'fileable_id')->where('fileable_type', \App\Constants\File::FILEABLE_TYPE_EMPLOYER_FILE);
    }

    public function employeeFiles()
    {
        return $this->hasMany(File::class, 'fileable_id')->where('fileable_type', \App\Constants\File::FILEABLE_TYPE_EMPLOYEE_FILE);
    }

    public function allowances()
    {
        return $this->hasMany(EmployeeAllowance::class);
    }

    public function salaryAdjustments()
    {
        return $this->hasMany(SalaryAdjustment::class);
    }

    public function taxInfo()
    {
        return $this->hasOne(EmployeeTaxInfo::class);
    }

    public function hongKongLeave()
    {
        return $this->hasOne(EmployeeHongKongLeave::class);
    }

    public function taxFormRecords()
    {
        return $this->hasMany(TaxFormRecord::class);
    }

    public function directorFees()
    {
        return $this->hasMany(DirectorFee::class);
    }

    public function gainShareOptions()
    {
        return $this->hasMany(GainShareOption::class);
    }
}
