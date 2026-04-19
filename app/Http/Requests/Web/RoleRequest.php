<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoleRequest extends FormRequest
{
    public function rules(): array
    {
        $rules = [];

        $routeName = $this->route()->getName();

        if ($routeName === 'roles.store') {
            $rules += [
                'code'  => ['required', 'string', 'max:10'],
                'name'  => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('roles')->where(function ($query) {
                        return $query->where('company_id', app('company_id'))->where('guard_name', 'api');
                    })
                ],
                'type'             => ['present', 'nullable', Rule::in(['department', 'position', 'employee']), 'required_if:ids,!null'],
                'target_ids'       => ['present', 'nullable', 'array'],
                'target_ids.*'     => ['integer', 'min:1', $this->validateTargetIds()],
                'permission_ids'   => ['present', 'nullable', 'array'],
                'permission_ids.*' => ['integer', 'min:1', 'exists:permissions,id']
            ];
        }

        if ($routeName === 'roles.update') {
            $rules += [
                'code'  => ['required', 'string', 'max:10'],
                'name'  => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('roles')->where(function ($query) {
                        return $query->where('company_id', app('company_id'))->where('guard_name', 'api');
                    })
                ],
                'type'             => ['present', 'nullable', Rule::in(['department', 'position', 'employee']), 'required_if:ids,!null'],
                'target_ids'       => ['present', 'nullable', 'array'],
                'target_ids.*'     => ['integer', 'min:1', $this->validateTargetIds()],
                'permission_ids'   => ['present', 'nullable', 'array'],
                'permission_ids.*' => ['integer', 'min:1', 'exists:permissions,id']
            ];
        }

        return $rules;
    }

    private function validateTargetIds()
    {
        return function ($attribute, $value, $fail) {
            $targetIds = $this->input('target_ids');

            if (empty($targetIds)) {
                return;
            }

            $model = match ($this->input('type')) {
                'department' => \App\Models\Department::class,
                'position'   => \App\Models\Position::class,
                'employee'   => \App\Models\Employee::class,
                default => null,
            };

            if (!$model) {
                $fail("Invalid type selected.");
                return;
            }

            $validCount = $model::where('company_id', app('company_id'))
                ->whereIn('id', $targetIds)
                ->count();

            if ($validCount !== count($targetIds)) {
                $fail("Invalid target IDs");
            }
        };
    }
}
