<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Validation\ValidationException;

class Approval extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'type',
        'related_id',
        'status',
        'levels', // 多層審核，如為空代表一層，假設兩層，裡面則為 2元素 陣列，個別表達其階層審核狀態。
        'comments',
        'approved_at',
        'approved_by'
    ];

    protected $casts = [
        'levels'      => 'array',
        'approved_at' => 'datetime',
    ];

    protected $appends = [
        'type_text',
        'status_text',
    ];

    public function getTypeTextAttribute()
    {
        return !is_null($this->type) ? __('translations.approval.type.' . $this->type ?? null) : null;
    }

    public function getTypeAttribute()
    {
        return \App\Constants\Approval::TYPE_TEXT[$this->attributes['type']] ?? null;
    }

    public function getStatusTextAttribute()
    {
        return !is_null($this->status) ? __('translations.approval.status.' . $this->status ?? null) : null;
    }

    public function getStatusAttribute()
    {
        return \App\Constants\Approval::STATUS_TEXT[$this->attributes['status']] ?? null;
    }

    public function approvedByEmployee()
    {
        return $this->belongsTo(Employee::class, 'approved_by', 'id');
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            if (!$model->validateLevels($model->levels)) {
                throw ValidationException::withMessages(['levels' => 'Invalid levels data.']);
            }
        });
    }

    public function validateLevels($levels)
    {
        if (is_array($levels)) {
            foreach ($levels as $level) {
                if (!isset($level['grade_id']) || !is_int($level['grade_id'])) {
                    return false;
                }
                if (!isset($level['status']) || !is_string($level['status'])) {
                    return false;
                }
                if (!isset($level['timestamp']) || !is_string($level['timestamp'])) {
                    return false;
                }
                if (!isset($level['comments']) || !is_string($level['comments'])) {
                    return false;
                }
            }
            return true;
        }
        return false;
    }

    public function getLevelsAttribute($value)
    {
        $levels = json_decode($value, true); // 轉換成陣列

        // 檢查每個 level 並添加 status_text
        if (is_array($levels)) {
            foreach ($levels as &$level) {
                if (isset($level['status'])) {
                    $level['status_text'] = __('translations.approval.status.' . \App\Constants\Approval::STATUS_TEXT[$level['status']] ?? null);
                }
            }
        }

        return $levels; // 返回處理過的 levels 陣列
    }
}
