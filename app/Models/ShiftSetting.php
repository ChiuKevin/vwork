<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ShiftSetting extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'handover_start_day',
        'handover_end_day',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
