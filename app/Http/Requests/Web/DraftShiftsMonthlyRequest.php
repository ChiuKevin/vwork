<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;

class DraftShiftsMonthlyRequest extends FormRequest
{
    public function rules()
    {
        $schedules = $this->get('schedules');
        return [
            'year_month'             => 'required|date_format:Y-m',
            'employee_ids'           => 'required|array|min:1|max:10',
            'employee_ids.*'         => 'required|exists:employees,id,deleted_at,NULL',
            'schedules'              => 'required|array|min:1|max:60',
            'schedules.*.day'        => [
                'required',
                'date_format:d',
                function ($attribute, $value, $fail) {
                    if (strlen($value) !== 2) {
                        $fail('The ' . $attribute . ' should be represented by two characters. EX: 01, 02');
                    }

                }
            ],
            'schedules.*.start_time' => [
                'required',
                'date_format:H:i',
                'before:schedules.*.end_time',
                function ($attribute, $value, $fail) use ($schedules) {
                    $index = array_search($value, array_column($schedules, 'start_time'));
                    $day = $schedules[$index]['day'];
                    foreach ($schedules as $key => $schedule) {
                        if ($index === $key) {
                            continue;
                        }

                        if ($schedule['day'] === $day) {
                            if ($value > $schedule['start_time'] && $value < $schedule['end_time']) {
                                $fail('The ' . $attribute . ' is between schedules.' . $key . '.start_time and schedules.' . $key . '.end_time');
                            }
                        }
                    }
                }
            ],
            'schedules.*.end_time'   => [
                'required',
                'date_format:H:i',
                'after:schedules.*.start_time',
                function ($attribute, $value, $fail) use ($schedules) {
                    $index = array_search($value, array_column($schedules, 'end_time'));
                    $day = $schedules[$index]['day'];
                    foreach ($schedules as $key => $schedule) {
                        if ($index === $key) {
                            continue;
                        }

                        if ($schedule['day'] === $day) {
                            if ($value > $schedule['start_time'] && $value < $schedule['end_time']) {
                                $fail('The ' . $attribute . ' is between schedules.' . $key . '.start_time and schedules.' . $key . '.end_time');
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
