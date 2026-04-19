<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class DraftShiftSubmission extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'shop_id',
        'status',
        'year',
        'month'
    ];
}
