<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ShiftRule extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'status',
        'type',
        'employment_mode',
        'shift_mode',
        'public_holiday_bonus'
    ];

    protected $appends = [
        'status_text',
        'status_value',
        'type_text',
        'type_value',
        'employment_mode_text',
        'employment_mode_value',
        'shift_mode_text',
        'shift_mode_value',
    ];

    public function getStatusAttribute()
    {
        return \App\Constants\ShiftRule::STATUS_TEXT[$this->attributes['status'] ?? null] ?? null;
    }

    public function getTypeAttribute()
    {
        return \App\Constants\ShiftRule::TYPE_TEXT[$this->attributes['type'] ?? null] ?? null;
    }

    public function getEmploymentModeAttribute()
    {
        return collect(json_decode($this->attributes['employment_mode'] ?? '', true))
            ->map(fn($mode) => \App\Constants\ShiftRule::EMPLOYMENT_MODE_TEXT[$mode] ?? null)
            ->filter()
            ->all() ?: null;
    }

    public function getShiftModeAttribute()
    {
        return collect(json_decode($this->attributes['shift_mode'] ?? '', true))
            ->map(fn($mode) => \App\Constants\ShiftRule::SHIFT_MODE_TEXT[$mode] ?? null)
            ->filter()
            ->all() ?: null;
    }

    public function getStatusTextAttribute()
    {
        return __('translations.shift_rule.status.' . (\App\Constants\ShiftRule::STATUS_TEXT[$this->attributes['status'] ?? null] ?? ''));
    }

    public function getStatusValueAttribute()
    {
        return $this->status;
    }

    public function getTypeTextAttribute()
    {
        return __('translations.shift_rule.type.' . (\App\Constants\ShiftRule::TYPE_TEXT[$this->attributes['type'] ?? null] ?? ''));
    }

    public function getTypeValueAttribute()
    {
        return $this->type;
    }

    public function getEmploymentModeTextAttribute()
    {
        return collect(json_decode($this->attributes['employment_mode'] ?? '', true))
            ->map(fn($mode) => __('translations.shift_rule.employment_mode.' . (\App\Constants\ShiftRule::EMPLOYMENT_MODE_TEXT[$mode] ?? null)))
            ->filter()
            ->all() ?: null;
    }

    public function getEmploymentModeValueAttribute()
    {
        return $this->employment_mode;
    }

    public function getShiftModeTextAttribute()
    {
        return collect(json_decode($this->attributes['shift_mode'] ?? '', true))
            ->map(fn($mode) => __('translations.shift_rule.shift_mode.' . (\App\Constants\ShiftRule::SHIFT_MODE_TEXT[$mode] ?? null)))
            ->filter()
            ->all() ?: null;
    }

    public function getShiftModeValueAttribute()
    {
        return $this->shift_mode;
    }

    public function shiftTimes()
    {
        return $this->belongsToMany(
            ShiftTime::class,
            'shift_rule_shift_times',
            'shift_rule_id',
            'shift_time_id'
        );
    }
}
