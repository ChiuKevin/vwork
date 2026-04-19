<?php

namespace App\Http\Requests\Web;

use App\Constants\General;
use App\Constants\HongKongLeave;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployeeHongKongLeaveRequest extends FormRequest
{
    public function rules()
    {
        return [
            'leave_hk_date'                 => 'required|date|date_format:Y-m-d',
            'post_departure_address'        => 'sometimes|nullable|string|max:1000',
            'employer_pays_salary_tax'      => ['required', Rule::in(General::YES_OR_NO_TEXT)],
            'deduction_under_tax_term'      => ['required', Rule::in(General::YES_OR_NO_TEXT)],
            'estimated_amount'              => 'sometimes|nullable|numeric|min:0|max:1000000',
            'non_deduction_reason'          => 'sometimes|nullable|string|max:1000',
            'leaving_reason'                => ['required', Rule::in(HongKongLeave::REASON_TEXT)],
            'leaving_reason_other_remarks'  => 'sometimes|nullable|string|max:255',
            'will_return_to_hk'             => ['required', Rule::in(General::YES_OR_NO_TEXT)],
            'estimated_return_date'         => 'sometimes|nullable|date|date_format:Y-m-d',
            'has_unexercised_share_options' => ['required', Rule::in(General::YES_OR_NO_TEXT)],
            'unexercised_share_count'       => 'sometimes|nullable|numeric|min:0|max:1000000',
            'share_option_granted_date'     => 'sometimes|nullable|date|date_format:Y-m-d',
        ];
    }
}
