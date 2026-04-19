<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class DraftShiftSubmissionEmployee extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'draft_shift_submission_id',
        'employee_id',
        'apply_date',
        'shift_days'
    ];
}
