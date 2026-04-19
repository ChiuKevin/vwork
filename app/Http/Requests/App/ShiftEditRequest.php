<?php

namespace App\Http\Requests\App;

use App\Constants\ShiftRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ShiftEditRequest extends FormRequest
{
    private int $shiftMode;

    protected function prepareForValidation()
    {
        $shiftMode = $this->getShiftMode();

        if (!in_array($shiftMode, [ShiftRule::SHIFT_MODE_ROTATING, ShiftRule::SHIFT_MODE_CUSTOM])) {
            throw ValidationException::withMessages([
                'shift_mode' => ['Invalid shift mode.'],
            ]);
        }

        $this->shiftMode = $shiftMode;
    }

    public function rules(): array
    {
        $rules = [];

        $routeName = $this->route()->getName();

        if ($routeName === 'shift-edits.applications') {
            $rules += [
                'type'     => ['present', 'array', Rule::in(['change', 'addition', 'deletion'])],
                'date'     => ['required', 'date_format:Y-m'],
                'page'     => ['nullable', 'integer', 'min:1'],
                'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
            ];
        } elseif ($routeName === 'shift-edits.applications.detail') {
            $rules += [
                'type' => ['present', 'string', Rule::in(['change', 'addition', 'deletion'])],
                'id'   => ['required', 'int'],
            ];
        } elseif ($routeName === 'shift-edits.calendar') {
            $rules += [
                'start_time' => ['required', 'date'],
                'end_time'   => ['required', 'date', 'after_or_equal:start_time'],
            ];
        } elseif ($routeName === 'shift-edits.shift-additions') {
            $rules += [
                'shop_id'       => ['required', 'int'],
                'date'          => ['required', 'date'],
                'apply_remarks' => ['present', 'nullable', 'string']
            ];

            if ($this->shiftMode === ShiftRule::SHIFT_MODE_ROTATING) {
                $rules += [
                    'shift_time_id' => ['required', 'int'],
                ];
            } elseif ($this->shiftMode === ShiftRule::SHIFT_MODE_CUSTOM) {
                $rules += [
                    'start_time'    => ['required', 'date_format:H:i'],
                    'end_time'      => ['required', 'date_format:H:i'],
                ];
            }
        } elseif ($routeName === 'shift-edits.shift-deletions') {
            $rules += [
                'shift_id'      => ['required', 'int'],
                'apply_remarks' => ['present', 'nullable', 'string']
            ];
        } elseif ($routeName === 'shift-edits.shift-changes') {
            $rules += [
                'shift_id'      => ['required', 'int'],
                'apply_remarks' => ['present', 'nullable', 'string']
            ];

            if ($this->shiftMode === ShiftRule::SHIFT_MODE_ROTATING) {
                $rules += [
                    'shift_time_id' => ['required', 'int'],
                ];
            } elseif ($this->shiftMode === ShiftRule::SHIFT_MODE_CUSTOM) {
                $rules += [
                    'start_time' => ['required', 'date_format:H:i'],
                    'end_time'   => ['required', 'date_format:H:i']
                ];
            }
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
