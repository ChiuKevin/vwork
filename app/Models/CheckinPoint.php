<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Constants\CheckinPoint as CheckinPointConstant;
use Illuminate\Validation\ValidationException;

class CheckinPoint extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'code',
        'status',
        'name',
        'type',
        'default_checkin_method',
        'checkin_periods',
        'remarks',
        'shop_id',
        'company_id',
    ];

    protected $casts = [
        'type'            => 'array',
        'checkin_periods' => 'array',
    ];

    protected $appends = [
        'status_text',
        'status_value',
    ];

    // Accessors
    public function getStatusTextAttribute()
    {
        return !is_null($this->status) ? __('translations.checkin_point.status.' . CheckinPointConstant::STATUS_TEXT[$this->status] ?? null) : null;
    }

    public function getStatusValueAttribute()
    {
        return !is_null($this->status) ? CheckinPointConstant::STATUS_TEXT[$this->status] : null;
    }

    // Scopes
    public function scopeIsStatus($query, $statusText)
    {
        if (is_array($statusText)) {
            $status = collect($statusText)->map(function ($text) {
                return CheckinPointConstant::STATUS[$text];
            })->toArray();

            return $query->whereIn('status', $status);
        }

        return $query->where('status', CheckinPointConstant::STATUS[$statusText]);
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            if (!$model->validateJsonFields()) {
                throw ValidationException::withMessages(['calculation_details' => 'Invalid calculation details']);
            }
        });
    }

    public function validateJsonFields()
    {
        // Validate type
        if (!is_array($this->type) || empty($this->type)) {
            return false;
        }

        $validTypes = ['bluetooth', 'qrcode', 'gps'];
        foreach ($this->type as $type) {

            if (!in_array($type, $validTypes)) {
                return false;
            }
        }

        // Validate checkin_periods
        if (!is_array($this->checkin_periods) || empty($this->checkin_periods)) {
            return false;
        }

        foreach ($this->checkin_periods as $period) {
            if (!isset($period['day']) || !isset($period['periods'])) {
                return false;
            }
            if (!is_array($period['periods'])) {
                return false;
            }
            foreach ($period['periods'] as $time) {
                if (!isset($time['start_time']) || !isset($time['end_time'])) {
                    return false;
                }
            }
        }

        return true;
    }

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }
}
