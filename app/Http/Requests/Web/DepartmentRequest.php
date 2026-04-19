<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Constants\Department as DepartmentConstants;

class DepartmentRequest extends FormRequest
{
    public function rules(): array
    {
        $department_id = $this->route('department');
        $company_id = app('company_id');

        // 如果是 archive 路由，只驗證 status
        if ($this->route()->getName() === 'departments.archive') {
            return [
                'status' => ['required', Rule::in(DepartmentConstants::STATUS_TEXT)]
            ];
        }

        $rules = [
            'code'           => [
                'required',
                'max:30',
                Rule::unique('departments', 'code')
                    ->where(function ($query) use ($company_id) {
                        $query->where('company_id', $company_id);
                    })
                    ->ignore($department_id)
            ],
            'is_independent' => ['required', Rule::in(DepartmentConstants::IS_INDEPENDENT_TEXT)],
            'name_zh'        => 'required|string|max:255',
            'name_en'        => 'required|string|max:255',
            'parent_id'      => 'present|nullable|integer|exists:departments,id',
        ];

        if ($this->isMethod('PUT')) {
            $rules['manager_id'] = 'sometimes|present|nullable|exists:employees,id,deleted_at,NULL';
        }

        return $rules;
    }
}
