<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Constants\Department as DepartmentConstant;

class Department extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'status',
        'code',
        'is_independent',
        'name_zh',
        'name_en',
        'parent_id',
        'manager_id',
        'company_id',
    ];

    protected $appends = [
        'status_text',
        'is_independent_text',
    ];

    public function getStatusTextAttribute()
    {
        return !is_null($this->status) ? __('translations.general.status.' . $this->status ?? null) : null;
    }

    public function getStatusAttribute()
    {
        return DepartmentConstant::STATUS_TEXT[$this->attributes['status']] ?? null;
    }

    public function getIsIndependentTextAttribute()
    {
        return !is_null($this->is_independent) ? __('translations.general.' . $this->is_independent ?? null) : null;
    }

    public function getIsIndependentAttribute()
    {
        return DepartmentConstant::IS_INDEPENDENT_TEXT[$this->attributes['is_independent']] ?? null;
    }

    public function parentDepartment()
    {
        return $this->belongsTo(Department::class, 'parent_id');
    }

    public function childrenDepartments()
    {
        return $this->hasMany(Department::class, 'parent_id');
    }

    public function managerInfo()
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function employees()
    {
        return $this->hasManyThrough(
            Employee::class,             // 最終目標模型 (Employee)
            EmployeeWorkDetail::class,    // 中介模型 (EmployeeWorkDetail)
            'department_id',              // 中介模型中的外鍵 (指向 Department 的 ID)
            'id',                         // 最終模型的主鍵 (Employee 的 ID)
            'id',                         // 本模型的主鍵 (Department 的 ID)
            'employee_id'                 // 中介模型指向最終模型的外鍵 (EmployeeWorkDetail 中的 employee_id)
        )
            ->where('employees.status', '!=', 0)
            ->whereHas('workDetail', function ($query) {
                $query->where('employment_status', '!=', 0);
            });
    }

    public function employeeWorkDetails()
    {
        return $this->hasMany(EmployeeWorkDetail::class, 'department_id');
    }

    public function employers()
    {
        return $this->hasMany(Employee::class)->where('type', \App\Constants\Employee::TYPE_EMPLOYER);
    }
}
