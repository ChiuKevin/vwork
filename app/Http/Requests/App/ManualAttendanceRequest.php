<?php

namespace App\Http\Requests\App;

use App\Models\AttendanceRecord;
use App\Constants\File as FileConstant;
use App\Constants\AttendanceRecord as AttendanceRecordConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ManualAttendanceRequest extends FormRequest
{
    public function rules()
    {
        return [
            'employee_id'            => 'required|exists:employees,id,deleted_at,NULL',
            'clock_type'             => [
                'required',
                Rule::in(AttendanceRecordConstant::CLOCK_TYPE_TEXT)
            ],
            'date'                   => 'required|date_format:Y-m-d',
            'checkin_point_id'       => 'required|exists:checkin_points,id',
            'previous_attendance_id' => [
                'required',
                function ($attribute, $value, $fail) {
                    if ((int)$value !== 0) {
                        $attendance = AttendanceRecord::where('id', $value)->with(['approval'])->first();
                        if (!$attendance) {
                            $fail('The ' . $attribute . ' presents this record does not exist in attendance_records');
                        }

                        if ($attendance->latest_attendance_id !== 0) {
                            $fail('The ' . $attribute . ' presents this record does not the latest');
                        }

                    }

                }
            ],
            'clock_time'             => 'required|date_format:H:i:s',
            'manual_checkin_reason'  => [
                'required',
                Rule::in(AttendanceRecordConstant::MANUAL_CHECKIN_REASON_TEXT)
            ],
            'reason_note'            => 'max:255|required_if:manual_checkin_reason,' . AttendanceRecordConstant::MANUAL_CHECKIN_REASON_TEXT[AttendanceRecordConstant::MANUAL_CHECKIN_REASON_OTHERS],
            'remarks'                => 'nullable|max:255',
            'files'                  => 'sometimes|array|min:0|max:5',
            'files.*'                => 'required|exists:files,id,fileable_type,' . FileConstant::FILEABLE_TYPE_ATTENDANCE_FILE,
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
