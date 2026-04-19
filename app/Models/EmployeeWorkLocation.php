<?php

namespace App\Models;

use App\Constants\EmployeeWorkLocation as EmployeeWorkLocationConstant;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeWorkLocation extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'is_primary',
        'employee_id',
        'shop_id',
    ];

    public function getIsPrimaryAttribute()
    {
        return EmployeeWorkLocationConstant::IS_PRIMARY_TEXT[$this->attributes['is_primary']] ?? null;
    }

    /**
     * Get the employee that owns the work location.
     */
    public function employee()
    {
        return $this->belongsTo('App\Models\Employee');
    }

    /**
     * Get the shop that owns the work location.
     */
    public function shop()
    {
        return $this->belongsTo('App\Models\Shop');
    }
}
