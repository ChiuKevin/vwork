<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Constants\EmployeeWorkDetail as EmployeeWorkDetailConstant;
use App\Constants\TaxForm as TaxFormConstant;

class TaxFormRequest extends FormRequest
{
    public function rules(Request $request): array
    {
        $company_id = app('company_id');

        if ($this->route()->getName() === 'tax-forms.index') {
            return [
                'tax_year'          => 'sometimes|nullable|date_format:Y',
                'tax_form_category' => [
                    'sometimes',
                    'nullable',
                    Rule::in(TaxFormConstant::TAX_FORM_CATEGORY_TEXT)
                ],
                'form_type'         => [
                    'sometimes',
                    'nullable',
                    Rule::in(TaxFormConstant::FORM_TYPE_TEXT)
                ],
                'form_format'       => [
                    'sometimes',
                    'nullable',
                    Rule::in(TaxFormConstant::FORM_FORMAT_TEXT)
                ],
            ];
        }

        return [
            'tax_form_category' => [
                'required',
                Rule::in(TaxFormConstant::TAX_FORM_CATEGORY_TEXT)
            ],
            'tax_year'          => 'required|date_format:Y',
            'form_type'         => [
                'required',
                function ($attribute, $value, $fail) use ($request) {
                    $category = $request->input('tax_form_category');
                    $allowed_types = TaxFormConstant::FORM_TYPE_MAP[$category];

                    if (!in_array($value, $allowed_types)) {
                        $fail("The $attribute must be one of: " . implode(', ', $allowed_types));
                    }
                },
            ],
            'form_format'       => [
                'required',
                function ($attribute, $value, $fail) use ($request) {
                    $category = $request->input('tax_form_category');
                    $allowed_formats = TaxFormConstant::FORM_FORMAT_MAP[$category];

                    if (!in_array($value, $allowed_formats)) {
                        $fail("The $attribute must be one of: " . implode(', ', $allowed_formats));
                    }
                },
            ],
            'employee_ids'      => 'required|array',
            'employee_ids.*'    => [
                'numeric',
                Rule::exists('employees', 'id')->where(function ($query) use ($company_id) {
                    $query->where('company_id', $company_id)
                        ->where('status', EmployeeWorkDetailConstant::STATUS_ACTIVE)
                        ->whereNull('deleted_at');
                }),
            ]
        ];
    }
}
