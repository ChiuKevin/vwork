<?php

namespace App\Models;

use App\Constants\General;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Constants\Company as CompanyConstant;

class Company extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'status',
        'name_zh',
        'name_en',
        'address_zh',
        'address_en',
        'phone_country_code',
        'phone',
        'fax_country_code',
        'fax',
        'email',
        'established_date',
        'registered_location',
        'tax_number',
        'br_number',
        'ci_number',
        'logo_path',
        'stamp_path',
        'signature_path',
        'remarks',
    ];

    public function getStatusAttribute()
    {
        return CompanyConstant::STATUS_TEXT[$this->attributes['status']] ?? null;
    }

    public function scopeIsStatus($query, $statusText)
    {
        if (is_array($statusText)) {
            $status = collect($statusText)->map(function ($text) {
                return CompanyConstant::STATUS[$text];
            })->toArray();

            return $query->whereIn('status', $status);
        }

        return $query->where('status', CompanyConstant::STATUS[$statusText]);
    }

    public function employees()
    {
        return $this->hasMany(Employee::class)->where('type', \App\Constants\Employee::TYPE_EMPLOYEE);
    }

    public function employers()
    {
        return $this->hasMany(Employee::class)->where('type', \App\Constants\Employee::TYPE_EMPLOYER);
    }

    public function primaryEmployer()
    {
        return $this->hasOne(Employee::class)->where([
            'type'                => \App\Constants\Employee::TYPE_EMPLOYER,
            'is_primary_employer' => General::YES
        ]);
    }

    public function departments()
    {
        return $this->hasMany(Department::class);
    }

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    public function positions()
    {
        return $this->hasMany(Position::class);
    }

    public function shops()
    {
        return $this->hasMany(Shop::class);
    }

    public function banks()
    {
        return $this->morphMany(BankInfo::class, 'related', 'type', 'related_id');
    }

    public function shiftSetting()
    {
        return $this->hasOne(ShiftSetting::class);
    }

    public function logo()
    {
        return $this->hasOne(File::class, 'fileable_id')->where('fileable_type', \App\Constants\File::FILEABLE_TYPE_COMPANY_LOGO);
    }

    public function signature()
    {
        return $this->hasOne(File::class, 'fileable_id')->where('fileable_type', \App\Constants\File::FILEABLE_TYPE_COMPANY_SIGNATURE);
    }

    public function stamp()
    {
        return $this->hasOne(File::class, 'fileable_id')->where('fileable_type', \App\Constants\File::FILEABLE_TYPE_COMPANY_STAMP);
    }
}
