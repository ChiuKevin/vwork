<?php

namespace App\Models;

use App\Constants\LeaveRecord as LeaveRecordConstant;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LeaveRecord extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'employee_id',
        'holiday_rule_id',
        'approver_id',
        'status',
        'type',
        'start_at',
        'end_at',
        'approved_at',
        'remarks',
        'comments'
    ];

    public function getStatusAttribute()
    {
        return LeaveRecordConstant::STATUS_TEXT[$this->attributes['status']] ?? null;
    }

    public function getTypeAttribute()
    {
        return LeaveRecordConstant::TYPE_TEXT[$this->attributes['type']] ?? null;
    }

    public function setStatusAttribute($value)
    {
        $this->attributes['status'] = LeaveRecordConstant::STATUS[$value];
    }

    public function setTypeAttribute($value)
    {
        $this->attributes['type'] = LeaveRecordConstant::TYPE[$value];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function holidayRule()
    {
        return $this->belongsTo(HolidayRule::class);
    }

    public function approval()
    {
        return $this->hasOne(Approval::class, 'related_id')
            ->where('type', \App\Constants\Approval::TYPE_LEAVE);
    }
}
