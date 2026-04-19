<?php

namespace App\Http\Requests\App;

use App\Constants\ShiftRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ShiftSubmissionRequest extends FormRequest
{
    public function rules(): array
    {
        $rules = [];

        $routeName = $this->route()->getName();

        if ($routeName === 'shift-submissions.applications') {
            $rules += [
                'page'     => ['nullable', 'integer', 'min:1'],
                'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            ];
        } elseif ($routeName === 'shift-submissions.submit') {
            $employee = DB::table('companies')
                ->join('employees', 'employees.company_id', '=', 'companies.id')
                ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
                ->join('users', 'users.id', '=', 'employees.user_id')
                ->where([
                    ['companies.id', app('company_id')],
                    ['users.id', Auth::user()->id]
                ])
                ->select(
                    'employee_work_details.shift_mode'
                )
                ->first();

            if ($employee->shift_mode === ShiftRule::SHIFT_MODE_CUSTOM) {
                $rules += [
                    'custom_times'              => ['present', 'nullable', 'array'],
                    'custom_times.*.date'       => ['required', 'date'],
                    'custom_times.*.start_time' => ['required', 'date_format:H:i'],
                    'custom_times.*.end_time'   => ['required', 'date_format:H:i'],
                ];
            } else {
                $rules += [
                    'shift_ids'   => ['present', 'nullable', 'array'],
                    'shift_ids.*' => ['integer'],
                ];
            }
        }

        return $rules;
    }
}
