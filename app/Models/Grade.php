<?php

namespace App\Models;

use App\Constants\Grade as GradeConstant;
use App\Constants\ShiftRule as ShiftRuleConstant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Grade extends BaseModel
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'status',
        'code',
        'name',
        'employment_mode',
        'targets',
        'remarks',
        'company_id',
    ];

    protected $casts = [
        'targets'    => 'array',
        'deleted_at' => 'datetime',
    ];

    protected $appends = [
        'status_text',
        'employment_mode_text',
    ];

    public function getStatusTextAttribute()
    {
        return !is_null($this->status) ? __('translations.general.status.' . $this->status ?? null) : null;
    }

    public function getStatusAttribute()
    {
        return GradeConstant::STATUS_TEXT[$this->attributes['status']] ?? null;
    }

    public function getEmploymentModeTextAttribute()
    {
        return !is_null($this->employment_mode) ? __('translations.shift_rule.employment_mode.' . $this->employment_mode ?? null) : null;
    }

    public function getEmploymentModeAttribute()
    {
        return ShiftRuleConstant::EMPLOYMENT_MODE_TEXT[$this->attributes['employment_mode']] ?? null;
    }

    /**
     * Get the targets attribute.
     *
     * @param string|null $value
     * @return array
     */
    public function getTargetsAttribute($value)
    {
        return json_decode($value, true) ?? [];
    }

    /**
     * Set the targets attribute.
     *
     * @param array $value
     */
    public function setTargetsAttribute($value)
    {
        $this->attributes['targets'] = json_encode($value);
    }

    public function employees()
    {
        return $this->hasManyThrough(
            Employee::class,             // 最終目標模型 (Employee)
            EmployeeWorkDetail::class,    // 中介模型 (EmployeeWorkDetail)
            'grade_id',              // 中介模型中的外鍵 (指向 Grade 的 ID)
            'id',                         // 最終模型的主鍵 (Employee 的 ID)
            'id',                         // 本模型的主鍵 (Grade 的 ID)
            'employee_id'                 // 中介模型指向最終模型的外鍵 (EmployeeWorkDetail 中的 employee_id)
        )
            ->where('employees.status', '!=', 0)
            ->whereHas('workDetail', function ($query) {
                $query->where('employment_status', '!=', 0);
            });
    }
}
