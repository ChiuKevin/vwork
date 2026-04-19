<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use App\Constants\EmployeeWorkDetail;
use App\Constants\SalaryType;
use App\Constants\ShiftRule;

class EmployeeWorkDetailRequest extends FormRequest
{
    public function rules()
    {
        if ($this->method() === 'PUT') {
            return [
                'employment_status'            => [
                    'required',
                    Rule::in(EmployeeWorkDetail::STATUS_TEXT)
                ],
                'grade_id'                     => 'required|exists:grades,id,deleted_at,NULL',
                'position_id'                  => 'required|exists:positions,id,deleted_at,NULL',
                'department_id'                => 'required|exists:departments,id,deleted_at,NULL',
                'work_phone_country_code'      => 'nullable|string|max:30',
                'work_phone'                   => 'nullable|string|max:30',
                'work_email'                   => 'nullable|email|max:255',
                'join_date'                    => 'required|date_format:Y-m-d',
                'probation_period'             => [
                    'required',
                    Rule::in(EmployeeWorkDetail::PROBATION_PERIOD_TEXT)
                ],
                'probation_end_date'           => 'required|date_format:Y-m-d',
                'unpaid_leave_start_date'      => 'present|nullable|date_format:Y-m-d',
                'unpaid_leave_end_date'        => 'present|nullable|date_format:Y-m-d',
                'notice_period'                => [
                    'required',
                    Rule::in(EmployeeWorkDetail::NOTICE_PERIOD_TEXT)
                ],
                'resignation_effective_date'   => 'present|nullable|date_format:Y-m-d',
                'resignation_reason'           => [
                    'required',
                    Rule::in(EmployeeWorkDetail::RESIGNATION_REASON_TEXT)
                ],
                'long_service_award'           => [
                    'required',
                    Rule::in(EmployeeWorkDetail::LONG_SERVICE_AWARD_TEXT)
                ],
                'resignation_date'             => 'present|nullable|date_format:Y-m-d',
                'resignation_payment_method'   => [
                    'required',
                    Rule::in(EmployeeWorkDetail::RESIGNATION_PAYMENT_METHOD_TEXT)
                ],
                'contract_mode'                => [
                    'required',
                    Rule::in(EmployeeWorkDetail::CONTRACT_MODE_TEXT)
                ],
                'contract_sign_date'           => 'present|nullable|date_format:Y-m-d',
                'contract_term'                => [
                    'required',
                    Rule::in(EmployeeWorkDetail::CONTRACT_TERM_TEXT)
                ],
                'contract_expiry_date'         => 'present|nullable|date_format:Y-m-d',
                'employment_mode'              => [
                    'required',
                    Rule::in(ShiftRule::EMPLOYMENT_MODE_TEXT)
                ],
                'shift_mode'                   => [
                    'required',
                    Rule::in(ShiftRule::SHIFT_MODE_TEXT)
                ],
                'special_shift_salary'         => [
                    'required',
                    Rule::in(EmployeeWorkDetail::SPECIAL_SHIFT_SALARY_TEXT)
                ],
                'salary_type'                  => [
                    'required',
                    Rule::in(EmployeeWorkDetail::SALARY_TYPE_TEXT)
                ],
                'basic_salary'                 => 'required|integer|min:0|max:99999999',
                'salary_rule_id'               => 'required|exists:salary_rules,id',
                'salary_payment_method'        => [
                    'required',
                    Rule::in(EmployeeWorkDetail::SALARY_PAYMENT_METHOD_TEXT)
                ],
                'attendance_rule_id'           => 'required|exists:attendance_rules,id,status,1',
                'attendance_available_modes'   => 'present|nullable|array',
                'attendance_available_modes.*' => [
                    'required',
                    Rule::in(EmployeeWorkDetail::CLOCKING_METHOD_TEXT),
                ],
                'work_from_home'               => [
                    'required',
                    Rule::in(EmployeeWorkDetail::WORK_FROM_HOME_TEXT)
                ],
                'work_from_home_address'       => 'present|nullable|max:255',
                'leave_rule_id'                => 'required|exists:leave_rules,id',
                'remarks'                      => 'present|nullable|max:255',
                'work_primary_location'        => [
                    'required',
                    function ($attribute, $value, $fail) {
                        if ($value === 0) {
                            return true;
                        }

                        $exists = DB::table('shops')
                            ->where(['id' => $value, 'status' => 1])
                            ->whereNull('deleted_at')
                            ->exists();

                        if (!$exists) {
                            $fail("The {$attribute} must be either 0 or a valid shop ID.");
                        }
                        return true;
                    },
                ],
                'shift_times'                  => 'present|nullable|array',
                'shift_times.*'                => ['required', 'exists:shift_times,id'],
                'work_other_locations'         => 'present|nullable|array',
                'work_other_locations.*'       => [
                    'required',
                    'exists:shops,id,deleted_at,NULL',
                    function ($attribute, $value, $fail) {
                        $primaryLocation = $this->get('work_primary_location');

                        if (is_null($primaryLocation)) {
                            $fail("The primary_location is missing or invalid.");
                        }

                        if ($primaryLocation === $value) {
                            $fail("The {$attribute} cannot be the same as primary_location.");
                        }
                    },
                ],
                'allowances'                   => 'present|nullable|array',
                'allowances.*.amount'          => 'required|regex:/^[0-9]+(\.[0-9][0-9]?)?$/|max:99999999',
                'allowances.*.payment_cycle'   => [
                    'required',
                    Rule::in(SalaryType::PAYMENT_CYCLE_TEXT)
                ],
                'allowances.*.salary_type_id'  => 'required|exists:salary_types,id',
                'file_ids'                     => 'sometimes|present|nullable|array',
                'files_ids.*'                  => 'sometimes|required|exists:files,id',
            ];
        }
    }
}
