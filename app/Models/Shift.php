<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Shift extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'shop_id',
        'shift_rule_time_id',
        'date'
    ];

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function shiftRuleTime()
    {
        return $this->belongsTo(ShiftRuleTime::class);
    }
}
