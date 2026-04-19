<?php

namespace App\Http\Requests\Web;

use App\Constants\SalaryType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SalaryTypeRequest extends FormRequest
{
    public function rules(): array
    {
        $salary_type_id = $this->route('salary_type');
        $company_id = app('company_id');

        return [
            'code'                             => [
                'required',
                'string',
                'max:30',
                Rule::unique('salary_types', 'code')
                    ->where(function ($query) use ($company_id) {
                        $query->where('company_id', $company_id);
                    })
                    ->ignore($salary_type_id)
            ],
            'name'                             => 'required|string|max:255',
            'category'                         => ['required', Rule::in(SalaryType::CATEGORY_TEXT)],
            'nature'                           => ['required', Rule::in(SalaryType::NATURE_TEXT)],
            'calculation_method'               => ['required', Rule::in(SalaryType::CALCULATION_METHOD_TEXT)],
            'calculation_amount'               => 'present|nullable|integer|min:0|max:99999999',
            'calculation_unit'                 => ['present', 'nullable', Rule::in(SalaryType::CALCULATION_UNIT_TEXT)],
            'calculation_percentage'           => 'present|nullable|integer|min:0|max:99999999',
            'regular_payment'                  => ['required', Rule::in(SalaryType::REGULAR_PAYMENT_TEXT)],
            'payment_cycle'                    => ['required', Rule::in(SalaryType::PAYMENT_CYCLE_TEXT)],
            'payment_cycle_month'              => ['present', 'nullable', Rule::in(SalaryType::PAYMENT_CYCLE_MONTH_TEXT)],
            'qualification_effective_time'     => ['required', Rule::in(SalaryType::QUALIFICATION_EFFECTIVE_TIME_TEXT)],
            'qualification_effective_quantity' => 'present|nullable|integer|min:0|max:99999999',
            'qualification_effective_unit'     => ['present', 'nullable', Rule::in(SalaryType::QUALIFICATION_EFFECTIVE_UNIT_TEXT)],
            'additional_qualification'         => ['required', Rule::in(SalaryType::ADDITIONAL_QUALIFICATION_TEXT)],
            'remarks'                          => 'present|nullable|string',
            'desc'                             => 'present|nullable|string',
        ];
    }
}
