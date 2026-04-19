<?php

namespace App\Http\Requests\Web;

use App\Models\Shift;
use App\Constants\Shift as ShiftConstant;
use Illuminate\Foundation\Http\FormRequest;

class UpdateShiftRequest extends FormRequest
{
    public function rules()
    {
        return [
            'shift_ids'   => 'required|array|min:1|max:100',
            'shift_ids.*' => [
                'required',
                function ($attribute, $value, $fail) {
                    $shift = Shift::where('id', $value)
                        ->where('status', '<>', ShiftConstant::STATUS_CANCELLED)
                        ->first();
                    if (!$shift) {
                        $fail('The ' . $attribute . ' does not exist in system');
                    }

                }

            ],
            'start_time'  => [
                'required',
                'date_format:H:i',
                'before:end_time'
            ],
            'end_time'    => [
                'required',
                'date_format:H:i',
                'after:start_time'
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
