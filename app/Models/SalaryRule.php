<?php

namespace App\Models;

use App\Constants\SalaryRule as SalaryRuleConstant;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SalaryRule extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'status',
        'code',
        'name',
        'assign_by_grade',
        'statutory_salary_types',
        'custom_salary_types',
        'remarks',
        'company_id',
        'grade_id',
    ];

    protected $casts = [
        'statutory_salary_types' => 'array',
        'custom_salary_types'    => 'array',
    ];

    protected $appends = [
        'status_text',
        'assign_by_grade_text',
    ];

    public function getStatusTextAttribute()
    {
        return !is_null($this->status) ? __('translations.general.status.' . $this->status ?? null) : null;
    }

    public function getStatusAttribute()
    {
        return SalaryRuleConstant::STATUS_TEXT[$this->attributes['status']] ?? null;
    }

    public function getAssignByGradeTextAttribute()
    {
        return !is_null($this->assign_by_grade) ? __('translations.general.' . $this->assign_by_grade ?? null) : null;
    }

    public function getAssignByGradeAttribute()
    {
        return SalaryRuleConstant::ASSIGN_BY_GRADE_TEXT[$this->attributes['assign_by_grade']] ?? null;
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            return $model->validateJsonFields();
        });
    }

    public function validateJsonFields()
    {
        // Validate statutory_salary_types
        if ($this->statutory_salary_types && !is_array($this->statutory_salary_types)) {
            return false;
        }

        if ($this->statutory_salary_types) {
            foreach ($this->statutory_salary_types as $category_id => $salary_type_ids) {
                if (!is_array($salary_type_ids)) {
                    return false;
                }
                foreach ($salary_type_ids as $salary_type_id) {
                    if (!is_int($salary_type_id)) {
                        return false;
                    }
                }
            }
        }

        // Validate custom_salary_types
        if ($this->custom_salary_types && !is_array($this->custom_salary_types)) {
            return false;
        }

        if ($this->custom_salary_types) {
            foreach ($this->custom_salary_types as $category_id => $salary_type_ids) {
                if (!is_array($salary_type_ids)) {
                    return false;
                }
                foreach ($salary_type_ids as $salary_type_id) {
                    if (!is_int($salary_type_id)) {
                        return false;
                    }
                }
            }
        }

        return true;
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

    public function employees()
    {
        return $this->hasMany(EmployeeWorkDetail::class);
    }
}
