<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Constants\Shop as ShopConstant;

class Shop extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'status',
        'code',
        'is_primary',
        'name_zh',
        'name_en',
        'address_zh',
        'address_en',
        'phone_country_code',
        'phone',
        'email',
        'start_business_time',
        'end_business_time',
        'company_id',
        'employee_id',
        'remarks',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    protected $appends = [
        'status_text',
        'is_primary_text',
    ];

    public function getStatusTextAttribute()
    {
        return !is_null($this->status) ? __('translations.general.status.' . $this->status ?? null) : null;
    }

    public function getStatusAttribute()
    {
        return ShopConstant::STATUS_TEXT[$this->attributes['status']] ?? null;
    }

    public function getIsPrimaryTextAttribute()
    {
        return !is_null($this->is_primary) ? __('translations.shop.is_primary.' . $this->is_primary ?? null) : null;
    }

    public function getIsPrimaryAttribute()
    {
        return ShopConstant::IS_PRIMARY_TEXT[$this->attributes['is_primary']] ?? null;
    }

    public function company()
    {
        return $this->belongsTo('App\Models\Company');
    }

    public function employee()
    {
        return $this->belongsTo('App\Models\Employee');
    }

    public function employees()
    {
        return $this->belongsToMany(Employee::class, 'employee_work_locations', 'shop_id', 'employee_id')
            ->where('employees.status', '!=', 0)
            ->whereHas('workDetail', function ($query) {
                $query->where('employment_status', '!=', 0);
            });
    }

    public function primaryEmployees()
    {
        return $this->belongsToMany(Employee::class, 'employee_work_locations', 'shop_id', 'employee_id')
            ->wherePivot('is_primary', 1)
            ->where('employees.status', '!=', 0)
            ->whereHas('workDetail', function ($query) {
                $query->where('employment_status', '!=', 0);
            });
    }

    public function pic()
    {
        return $this->hasOne(File::class, 'fileable_id')->where('fileable_type', \App\Constants\File::FILEABLE_TYPE_STORE_PICS);
    }
}
