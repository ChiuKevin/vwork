<?php

namespace App\Http\Requests\App;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ShiftEditManagementRequest extends FormRequest
{
    public function rules(): array
    {
        $rules = [];

        $routeName = $this->route()->getName();

        if ($routeName === 'shift-edits.management.applications') {
            $rules += [
                'type'         => ['present', 'array', Rule::in(['change', 'addition', 'deletion'])],
                'date'         => ['required', 'date_format:Y-m'],
                'employee_ids' => ['present', 'nullable', 'array'],
                'employees.*'  => ['integer'],
                'page'         => ['nullable', 'integer', 'min:1'],
                'per_page'     => ['nullable', 'integer', 'min:1', 'max:100'],
            ];
        } elseif ($routeName === 'shift-edits.management.applications.detail') {
            $rules += [
                'type' => ['present', 'string', Rule::in(['change', 'addition', 'deletion'])],
                'id'   => ['required', 'int'],
            ];
        } elseif ($routeName === 'shift-edits.management.applications.check') {
            $rules += [
                'type' => ['present', 'string', Rule::in(['change', 'addition', 'deletion'])],
                'id'   => ['required', 'int'],
            ];
        } elseif ($routeName === 'shift-edits.management.applications.approve') {
            $rules += [
                'type'             => ['present', 'string', Rule::in(['change', 'addition', 'deletion'])],
                'id'               => ['required', 'int'],
                'action'           => ['required', 'string', Rule::in(['accept', 'reject'])],
                'approved_remarks' => ['present', 'nullable', 'string']
            ];
        }

        return $rules;
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $companyId = app('company_id');
            $employeeIds = $this->input('employee_ids', []);

            if (!empty($employeeIds)) {
                $validEmployeeIds = DB::table('employees')
                    ->where('company_id', $companyId)
                    ->whereIn('id', $employeeIds)
                    ->pluck('id')
                    ->toArray();

                $invalidEmployees = array_diff($employeeIds, $validEmployeeIds);

                if (!empty($invalidEmployees)) {
                    $validator->errors()->add(
                        'employee_ids',
                        'Invalid employee ids'
                    );
                }
            }
        });
    }
}
