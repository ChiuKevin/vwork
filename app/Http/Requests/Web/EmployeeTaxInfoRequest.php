<?php

namespace App\Http\Requests\Web;

use App\Constants\General;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeTaxInfoRequest extends FormRequest
{
    public function rules()
    {
        return [
            'has_provided_accommodation'       => ['required', Rule::in(General::YES_OR_NO_TEXT)],
            'address'                          => 'sometimes|nullable|string|max:1000',
            'accommodation_type'               => 'sometimes|nullable|string|max:50',
            'employer_rent_to_landlord'        => 'sometimes|nullable|numeric|min:0|max:1000000',
            'employee_rent_to_landlord'        => 'sometimes|nullable|numeric|min:0|max:1000000',
            'employer_reimburse_employee_rent' => 'sometimes|nullable|numeric|min:0|max:1000000',
            'employee_rent_to_employer'        => 'sometimes|nullable|numeric|min:0|max:1000000',
            'income_paid_by_non_hk_company'    => ['required', Rule::in(General::YES_OR_NO_TEXT)],
            'non_hk_company_name'              => 'sometimes|nullable|string|max:255',
            'non_hk_company_address'           => 'sometimes|nullable|string|max:1000',
            'amount_if_known'                  => 'sometimes|nullable|numeric|min:0|max:1000000',
            'share_option_before_employment'   => ['required', Rule::in(General::YES_OR_NO_TEXT)],
            'share_option_file_ids'            => 'sometimes|nullable|array',
            'share_option_file_ids.*'          => 'sometimes|required|exists:files,id',
        ];
    }
}
