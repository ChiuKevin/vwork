<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class DraftShiftEmployee extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'draft_shift_id',
        'employee_id',
        'last_draft_shift_id',
    ];
}
