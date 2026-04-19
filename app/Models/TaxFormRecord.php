<?php

namespace App\Models;

use App\Constants\TaxForm as TaxFormConstant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaxFormRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'company_id',
        'tax_year',
        'tax_form_category',
        'form_type',
        'form_format',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $appends = [
        'tax_form_category_text',
        'form_type_text',
        'form_format_text',
    ];

    public function getTaxFormCategoryTextAttribute()
    {
        return !is_null($this->tax_form_category) ? __('translations.tax_form.tax_form_category.' . ($this->tax_form_category) ?? null) : null;
    }

    public function getTaxFormCategoryAttribute()
    {
        return TaxFormConstant::TAX_FORM_CATEGORY_TEXT[$this->attributes['tax_form_category']] ?? null;
    }

    public function getFormTypeTextAttribute()
    {
        return !is_null($this->form_type) ? __('translations.tax_form.form_type.' . ($this->form_type) ?? null) : null;
    }

    public function getFormTypeAttribute()
    {
        return TaxFormConstant::FORM_TYPE_TEXT[$this->attributes['form_type']] ?? null;
    }

    public function getFormFormatTextAttribute()
    {
        return !is_null($this->form_format) ? __('translations.tax_form.form_format.' . ($this->form_format) ?? null) : null;
    }

    public function getFormFormatAttribute()
    {
        return TaxFormConstant::FORM_FORMAT_TEXT[$this->attributes['form_format']] ?? null;
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id', 'id');
    }
}
