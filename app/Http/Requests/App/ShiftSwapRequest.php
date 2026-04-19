<?php

namespace App\Http\Requests\App;

use App\Constants\ShiftRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ShiftSwapRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $shiftMode = $this->getShiftMode();

        if ($shiftMode !== ShiftRule::SHIFT_MODE_ROTATING) {
            throw ValidationException::withMessages([
                'shift_mode' => ['Invalid shift mode.'],
            ]);
        }
    }

    public function rules(): array
    {
        $rules = [];

        $routeName = $this->route()->getName();

        if ($routeName === 'shift-swaps.applications') {
            $rules += [
                'type'     => ['present', 'array', Rule::in(['application', 'invitation'])],
                'date'     => ['required', 'date_format:Y-m'],
                'page'     => ['nullable', 'integer', 'min:1'],
                'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            ];
        } elseif ($routeName === 'shift-swaps.applications.detail') {
            $rules += [
                'type' => ['required', 'string', Rule::in(['application', 'invitation'])],
                'id'   => ['required', 'int'],
            ];
        } elseif ($routeName === 'shift-swaps.applications.detail.respond') {
            $rules += [
                'id'      => ['required', 'int'],
                'respond' => ['required', 'string', Rule::in(['accept', 'reject'])],
            ];
        } elseif ($routeName === 'shift-swaps.current-shifts') {
            $rules += [
                'start_time' => ['required', 'date'],
                'end_time'   => ['required', 'date', 'after_or_equal:start_time'],
            ];
        } elseif ($routeName === 'shift-swaps.target-shifts') {
            $rules += [
                'start_time' => ['required', 'date'],
                'end_time'   => ['required', 'date', 'after_or_equal:start_time'],
            ];
        } elseif ($routeName === 'shift-swaps.submit') {
            $rules += [
                'current_shift_id'      => ['required', 'int'],
                'target_shift_id'       => ['required', 'int'],
                'target_employee_ids'   => ['present', 'array'],
                'target_employee_ids.*' => ['int'],
                'apply_remarks'         => ['present', 'nullable', 'string']
            ];
        }

        return $rules;
    }

    private function getShiftMode(): int
    {
        return DB::table('employee_work_details')
            ->join('employees', 'employee_work_details.employee_id', '=', 'employees.id')
            ->join('companies', 'employees.company_id', '=', 'companies.id')
            ->where('companies.id', app('company_id'))
            ->where('employees.user_id', Auth::id())
            ->value('employee_work_details.shift_mode');
    }
}
