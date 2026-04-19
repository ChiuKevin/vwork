<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Constants\AttendanceRecord as AttendanceRecordConstant;

class AttendanceRecord extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'type',
        'checkin_type',
        'date',
        'clock_in_time',
        'clock_out_time',
        'manual_checkin_reason',
        'reason_note',
        'remarks',
        'employee_id',
        'checkin_point_id',
        'shop_id',
        'company_id',
    ];

    protected $appends = [
        'type_text',
        'type_value',
        'checkin_type_text',
        'checkin_type_value',
        'manual_checkin_reason_text',
        'manual_checkin_reason_value'
    ];

    // Accessors
    public function getTypeTextAttribute()
    {
        return !is_null($this->type) ? __('translations.attendance_record.type.' . AttendanceRecordConstant::TYPE_TEXT[$this->type] ?? null) : null;
    }

    public function getTypeValueAttribute()
    {
        return !is_null($this->type) ? AttendanceRecordConstant::TYPE_TEXT[$this->type] : null;
    }

    // Accessors
    public function getCheckinTypeTextAttribute()
    {
        return !is_null($this->checkin_type) ? __('translations.attendance_record.checkin_type.' . AttendanceRecordConstant::CHECKIN_TYPE_TEXT[$this->checkin_type] ?? null) : null;
    }

    public function getCheckinTypeValueAttribute()
    {
        return !is_null($this->checkin_type) ? AttendanceRecordConstant::CHECKIN_TYPE_TEXT[$this->checkin_type] : null;
    }

    public function getManualCheckinReasonTextAttribute()
    {
        return !is_null($this->manual_checkin_reason) ? __('translations.attendance_record.manual_checkin_reason.' . AttendanceRecordConstant::MANUAL_CHECKIN_REASON_TEXT[$this->manual_checkin_reason] ?? null) : null;
    }

    public function getManualCheckinReasonValueAttribute()
    {
        return !is_null($this->manual_checkin_reason) ? AttendanceRecordConstant::MANUAL_CHECKIN_REASON_TEXT[$this->manual_checkin_reason] : null;
    }

    // Scopes
    public function scopeIsCheckinType($query, $checkinTypeText)
    {
        if (is_array($checkinTypeText)) {
            $checkinTypes = collect($checkinTypeText)->map(function ($text) {
                return AttendanceRecordConstant::CHECKIN_TYPE[$text];
            })->toArray();

            return $query->whereIn('checkin_type', $checkinTypes);
        }

        return $query->where('checkin_type', AttendanceRecordConstant::CHECKIN_TYPE[$checkinTypeText]);
    }

    public function scopeIsManualCheckinReason($query, $manualCheckinReasonText)
    {
        if (is_array($manualCheckinReasonText)) {
            $manualCheckinReasons = collect($manualCheckinReasonText)->map(function ($text) {
                return AttendanceRecordConstant::MANUAL_CHECKIN_REASON[$text];
            })->toArray();

            return $query->whereIn('manual_checkin_reason', $manualCheckinReasons);
        }

        return $query->where('manual_checkin_reason', AttendanceRecordConstant::MANUAL_CHECKIN_REASON[$manualCheckinReasonText]);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function checkinPoint()
    {
        return $this->belongsTo(CheckinPoint::class);
    }

    public function approval()
    {
        return $this->hasOne(Approval::class, 'related_id')
            ->where('type', \App\Constants\Approval::TYPE_ATTENDANCE);
    }
}
