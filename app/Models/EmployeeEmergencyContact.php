<?php

namespace App\Models;

use App\Constants\EmployeeEmergencyContact as EmployeeEmergencyContactConstant;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeEmergencyContact extends BaseModel
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'name_zh',
        'name_en',
        'relationship',
        'phone_country_code',
        'phone',
    ];

    protected $appends = [
        'relationship_text'
    ];

    public function getRelationshipAttribute()
    {
        return EmployeeEmergencyContactConstant::RELATIONSHIP_TEXT[$this->attributes['relationship']] ?? null;
    }

    public function getRelationshipTextAttribute()
    {
        return !is_null($this->relationship) ? __('translations.employee_emergency_contact.relationship.' . $this->relationship ?? null) : null;
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
