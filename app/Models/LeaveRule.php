<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class LeaveRule extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'rule_name',
        'holiday_rule_ids',
    ];

    protected $casts = [
        'created_at'       => 'datetime',
        'updated_at'       => 'datetime',
        'holiday_rule_ids' => 'array',
    ];

}
