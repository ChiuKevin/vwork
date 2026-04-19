<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Constants\AttendanceRule as AttendanceRuleConstant;
use App\Constants\General;

class AttendanceRule extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'rule_code',
        'status',
        'rule_name',
        'base_time',
        'supported_modes',
        'late_restriction',
        'late_grace_period',
        'late_penalty',
        'late_deduction_method',
        'early_leave_restriction',
        'early_leave_grace_period',
        'early_leave_penalty',
        'early_leave_deduction_method',
        'overtime_minimum',
        'absent_restriction',
        'absent_penalty',
        'absent_deduction_method',
        'remarks',
        'company_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'supported_modes' => 'array',
    ];

    protected $appends = [
        'status_text',
        'status_value',
        'base_time_text',
        'base_time_value',
        'late_restriction_text',
        'late_restriction_value',
        'late_penalty_text',
        'late_penalty_value',
        'late_deduction_method_text',
        'late_deduction_method_value',
        'early_leave_restriction_text',
        'early_leave_restriction_value',
        'early_leave_penalty_text',
        'early_leave_penalty_value',
        'early_leave_deduction_method_text',
        'early_leave_deduction_method_value',
        'absent_restriction_text',
        'absent_restriction_value',
        'absent_penalty_text',
        'absent_penalty_value',
        'absent_deduction_method_text',
        'absent_deduction_method_value',
    ];

    // Accessors
    public function getStatusTextAttribute()
    {
        return !is_null($this->status) ? __('translations.general.' . AttendanceRuleConstant::STATUS_TEXT[$this->status] ?? null) : null;
    }

    public function getStatusValueAttribute()
    {
        return !is_null($this->status) ? AttendanceRuleConstant::STATUS_TEXT[$this->status] : null;
    }

    public function getBaseTimeTextAttribute()
    {
        return !is_null($this->base_time) ? __('translations.attendance_rule.base_time.' . AttendanceRuleConstant::BASE_TIME_TEXT[$this->base_time] ?? null) : null;
    }

    public function getBaseTimeValueAttribute()
    {
        return !is_null($this->base_time) ? AttendanceRuleConstant::BASE_TIME_TEXT[$this->base_time] : null;
    }

    public function getLateRestrictionTextAttribute()
    {
        return !is_null($this->late_restriction) ? __('translations.general.' . AttendanceRuleConstant::LATE_RESTRICTION_TEXT[$this->late_restriction] ?? null) : null;
    }

    public function getLateRestrictionValueAttribute()
    {
        return !is_null($this->late_restriction) ? AttendanceRuleConstant::LATE_RESTRICTION_TEXT[$this->late_restriction] : null;
    }

    public function getLatePenaltyTextAttribute()
    {
        return !is_null($this->late_penalty) ? __('translations.general.' . AttendanceRuleConstant::LATE_PENALTY_TEXT[$this->late_penalty] ?? null) : null;
    }

    public function getLatePenaltyValueAttribute()
    {
        return !is_null($this->late_penalty) ? AttendanceRuleConstant::LATE_PENALTY_TEXT[$this->late_penalty] : null;
    }

    public function getLateDeductionMethodTextAttribute()
    {
        return !is_null($this->late_deduction_method) ? __('translations.attendance_rule.late_deduction_method.' . AttendanceRuleConstant::LATE_DEDUCTION_METHOD_TEXT[$this->late_deduction_method] ?? null) : null;
    }

    public function getLateDeductionMethodValueAttribute()
    {
        return !is_null($this->late_deduction_method) ? AttendanceRuleConstant::LATE_DEDUCTION_METHOD_TEXT[$this->late_deduction_method] : null;
    }

    public function getEarlyLeaveRestrictionTextAttribute()
    {
        return !is_null($this->early_leave_restriction) ? __('translations.general.' . AttendanceRuleConstant::EARLY_LEAVE_RESTRICTION_TEXT[$this->early_leave_restriction] ?? null) : null;
    }

    public function getEarlyLeaveRestrictionValueAttribute()
    {
        return !is_null($this->early_leave_restriction) ? AttendanceRuleConstant::EARLY_LEAVE_RESTRICTION_TEXT[$this->early_leave_restriction] : null;
    }

    public function getEarlyLeavePenaltyTextAttribute()
    {
        return !is_null($this->early_leave_penalty) ? __('translations.general.' . AttendanceRuleConstant::EARLY_LEAVE_PENALTY_TEXT[$this->early_leave_penalty] ?? null) : null;
    }

    public function getEarlyLeavePenaltyValueAttribute()
    {
        return !is_null($this->early_leave_penalty) ? AttendanceRuleConstant::EARLY_LEAVE_PENALTY_TEXT[$this->early_leave_penalty] : null;
    }

    public function getEarlyLeaveDeductionMethodTextAttribute()
    {
        return !is_null($this->early_leave_deduction_method) ? __('translations.attendance_rule.early_leave_deduction_method.' . AttendanceRuleConstant::EARLY_LEAVE_DEDUCTION_METHOD_TEXT[$this->early_leave_deduction_method] ?? null) : null;
    }

    public function getEarlyLeaveDeductionMethodValueAttribute()
    {
        return !is_null($this->early_leave_deduction_method) ? AttendanceRuleConstant::EARLY_LEAVE_DEDUCTION_METHOD_TEXT[$this->early_leave_deduction_method] : null;
    }

    public function getAbsentRestrictionTextAttribute()
    {
        return !is_null($this->absent_restriction) ? __('translations.general.' . AttendanceRuleConstant::ABSENT_RESTRICTION_TEXT[$this->absent_restriction] ?? null) : null;
    }

    public function getAbsentRestrictionValueAttribute()
    {
        return !is_null($this->absent_restriction) ? AttendanceRuleConstant::ABSENT_RESTRICTION_TEXT[$this->absent_restriction] : null;
    }

    public function getAbsentPenaltyTextAttribute()
    {
        return !is_null($this->absent_penalty) ? __('translations.general.' . AttendanceRuleConstant::ABSENT_PENALTY_TEXT[$this->absent_penalty] ?? null) : null;
    }

    public function getAbsentPenaltyValueAttribute()
    {
        return !is_null($this->absent_penalty) ? AttendanceRuleConstant::ABSENT_PENALTY_TEXT[$this->absent_penalty] : null;
    }

    public function getAbsentDeductionMethodTextAttribute()
    {
        return !is_null($this->absent_deduction_method) ? __('translations.attendance_rule.absent_deduction_method.' . AttendanceRuleConstant::ABSENT_DEDUCTION_METHOD_TEXT[$this->absent_deduction_method] ?? null) : null;
    }

    public function getAbsentDeductionMethodValueAttribute()
    {
        return !is_null($this->absent_deduction_method) ? AttendanceRuleConstant::ABSENT_DEDUCTION_METHOD_TEXT[$this->absent_deduction_method] : null;
    }


    // Scopes
    public function scopeIsStatus($query, $statusText)
    {
        if (is_array($statusText)) {
            $status = collect($statusText)->map(function ($text) {
                return AttendanceRuleConstant::STATUS[$text];
            })->toArray();

            return $query->whereIn('status', $status);
        }

        return $query->where('status', AttendanceRuleConstant::STATUS[$statusText]);
    }

    public function scopeIsBaseTime($query, $baseTimeText)
    {
        if (is_array($baseTimeText)) {
            $baseTimes = collect($baseTimeText)->map(function ($text) {
                return AttendanceRuleConstant::BASE_TIME[$text];
            })->toArray();

            return $query->whereIn('base_time', $baseTimes);
        }

        return $query->where('base_time', AttendanceRuleConstant::BASE_TIME[$baseTimeText]);
    }

    public function scopeIsLateRestriction($query, $lateRestrictionText)
    {
        if (is_array($lateRestrictionText)) {
            $lateRestrictions = collect($lateRestrictionText)->map(function ($text) {
                return AttendanceRuleConstant::LATE_RESTRICTION[$text];
            })->toArray();

            return $query->whereIn('late_restriction', $lateRestrictions);
        }

        return $query->where('late_restriction', AttendanceRuleConstant::LATE_RESTRICTION[$lateRestrictionText]);
    }

    public function scopeIsLatePenalty($query, $latePenaltyText)
    {
        if (is_array($latePenaltyText)) {
            $latePenalties = collect($latePenaltyText)->map(function ($text) {
                return AttendanceRuleConstant::LATE_PENALTY[$text];
            })->toArray();

            return $query->whereIn('late_penalty', $latePenalties);
        }

        return $query->where('late_penalty', AttendanceRuleConstant::LATE_PENALTY[$latePenaltyText]);
    }

    public function scopeIsLateDeductionMethod($query, $lateDeductionMethodText)
    {
        if (is_array($lateDeductionMethodText)) {
            $lateDeductionMethods = collect($lateDeductionMethodText)->map(function ($text) {
                return AttendanceRuleConstant::LATE_DEDUCTION_METHOD[$text];
            })->toArray();

            return $query->whereIn('late_deduction_method', $lateDeductionMethods);
        }

        return $query->where('late_deduction_method', AttendanceRuleConstant::LATE_DEDUCTION_METHOD[$lateDeductionMethodText]);
    }

    public function scopeIsEarlyLeaveRestriction($query, $earlyLeaveRestrictionText)
    {
        if (is_array($earlyLeaveRestrictionText)) {
            $earlyLeaveRestrictions = collect($earlyLeaveRestrictionText)->map(function ($text) {
                return AttendanceRuleConstant::EARLY_LEAVE_RESTRICTION[$text];
            })->toArray();

            return $query->whereIn('early_leave_restriction', $earlyLeaveRestrictions);
        }

        return $query->where('early_leave_restriction', AttendanceRuleConstant::EARLY_LEAVE_RESTRICTION[$earlyLeaveRestrictionText]);
    }

    public function scopeIsEarlyLeavePenalty($query, $earlyLeavePenaltyText)
    {
        if (is_array($earlyLeavePenaltyText)) {
            $earlyLeavePenalties = collect($earlyLeavePenaltyText)->map(function ($text) {
                return AttendanceRuleConstant::EARLY_LEAVE_PENALTY[$text];
            })->toArray();

            return $query->whereIn('early_leave_penalty', $earlyLeavePenalties);
        }

        return $query->where('early_leave_penalty', AttendanceRuleConstant::EARLY_LEAVE_PENALTY[$earlyLeavePenaltyText]);
    }

    public function scopeIsEarlyLeaveDeductionMethod($query, $earlyLeaveDeductionMethodText)
    {
        if (is_array($earlyLeaveDeductionMethodText)) {
            $earlyLeaveDeductionMethods = collect($earlyLeaveDeductionMethodText)->map(function ($text) {
                return AttendanceRuleConstant::EARLY_LEAVE_DEDUCTION_METHOD[$text];
            })->toArray();

            return $query->whereIn('early_leave_deduction_method', $earlyLeaveDeductionMethods);
        }

        return $query->where('early_leave_deduction_method', AttendanceRuleConstant::EARLY_LEAVE_DEDUCTION_METHOD[$earlyLeaveDeductionMethodText]);
    }

    public function scopeIsAbsentRestriction($query, $absentRestrictionText)
    {
        if (is_array($absentRestrictionText)) {
            $absentRestrictions = collect($absentRestrictionText)->map(function ($text) {
                return AttendanceRuleConstant::ABSENT_RESTRICTION[$text];
            })->toArray();

            return $query->whereIn('absent_restriction', $absentRestrictions);
        }

        return $query->where('absent_restriction', AttendanceRuleConstant::ABSENT_RESTRICTION[$absentRestrictionText]);
    }

    public function scopeIsAbsentPenalty($query, $absentPenaltyText)
    {
        if (is_array($absentPenaltyText)) {
            $absentPenalties = collect($absentPenaltyText)->map(function ($text) {
                return AttendanceRuleConstant::ABSENT_PENALTY[$text];
            })->toArray();

            return $query->whereIn('absent_penalty', $absentPenalties);
        }

        return $query->where('absent_penalty', AttendanceRuleConstant::ABSENT_PENALTY[$absentPenaltyText]);
    }

    public function scopeIsAbsentDeductionMethod($query, $absentDeductionMethodText)
    {
        if (is_array($absentDeductionMethodText)) {
            $absentDeductionMethods = collect($absentDeductionMethodText)->map(function ($text) {
                return AttendanceRuleConstant::ABSENT_DEDUCTION_METHOD[$text];
            })->toArray();

            return $query->whereIn('absent_deduction_method', $absentDeductionMethods);
        }

        return $query->where('absent_deduction_method', AttendanceRuleConstant::ABSENT_DEDUCTION_METHOD[$absentDeductionMethodText]);
    }
}
