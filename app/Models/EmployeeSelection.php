<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeSelection extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'type',
        'field_name',
        'field_content',
    ];

    /**
     * Get the employee that owns the selection.
     */
    public function employee()
    {
        return $this->belongsTo('App\Models\Employee');
    }
}
