<?php

namespace App\Models;

use App\Constants\DirectorFee as DirectorFeeConstant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DirectorFee extends Model
{
    use HasFactory;

    protected $fillable = [
        'tax_year',
        'employee_id',
        'company_id',
        'amount',
        'start_date',
        'end_date',
        'status',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $appends = [
        'status_text',
    ];

    public function getStatusTextAttribute()
    {
        return !is_null($this->status) ? __('translations.general.status.' . $this->status ?? null) : null;
    }

    public function getStatusAttribute()
    {
        return DirectorFeeConstant::STATUS_TEXT[$this->attributes['status']] ?? null;
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}
