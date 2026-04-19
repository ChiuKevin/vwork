<?php

namespace App\Http\Requests\Web;

use App\Models\Department;
use Illuminate\Foundation\Http\FormRequest;

class DepartmentApprovalShiftsRequest extends FormRequest
{
    public function rules()
    {
        return [
            'departments' => [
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
