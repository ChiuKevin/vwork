<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class ExpenseType extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'remarks',
        'company_id',
    ];

    protected $casts = [
    ];

    protected $appends = [
    ];
}
