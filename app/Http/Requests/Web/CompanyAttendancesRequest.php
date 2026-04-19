<?php

namespace App\Http\Requests\Web;

use App\Models\Department;
use App\Constants\AttendanceRecord as AttendanceRecordConstant;
use Illuminate\Foundation\Http\FormRequest;

class CompanyAttendancesRequest extends FormRequest
{
    public function rules()
    {
        return [
            'date'         => 'sometimes|date_format:Y-m-d',
            'departments'  => [
                'sometimes',
                function ($attribute, $value, $fail) {
                    if (!empty($value)) {
                        if (!preg_match('/^\w+(?:(?:\, ?\w+){1,2})?$/', $value)) {
                            $fail('The ' . $attribute . ' is invalid, follow the rule likes this Ex: 1,2,3');
                        }

                        $checks = explode(',', $value);
                        foreach ($checks as $check) {
                            $department = Department::where('id', $check)->where('deleted_at', NULL)->first();
                            if (!$department) {
                                $fail('The ' . $attribute . '-value:' . $check . ' resents this id does not exist in departments');
                            }
                        }

                    }

                }
            ],
            'filterStatus' => [
                'sometimes',
                function ($attribute, $value, $fail) {
                    if (!empty($value)) {
                        if (!preg_match('/^\w+(?:(?:\, ?\w+){1,2})?$/', $value)) {
                            $fail('The ' . $attribute . ' is invalid, follow the rule likes this Ex: on_time,later');
                        }

                        $checks = explode(',', $value);
                        foreach ($checks as $check) {
                            if (!in_array($check, AttendanceRecordConstant::FILTER_STATUS_TEXT)) {
                                $fail('The ' . $attribute . '-value:' . $check . ' resents this value does not match filter status');
                            }
                        }

                    }

                }
            ]
        ];

    }

    // public function messages()
    // {
    //     return [
    //         'email.required' => __('auth.email_required'),
    //         'email.email' => __('auth.email_invalid'),
    //         'password.required' => __('auth.password_required'),
    //         'password.min' => __('auth.password_min'),
    //     ];
    // }
}
