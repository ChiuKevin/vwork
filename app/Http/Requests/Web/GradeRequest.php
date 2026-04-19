<?php

namespace App\Http\Requests\Web;

use App\Constants\EmployeeWorkDetail as EmployeeWorkDetailConstant;
use App\Constants\Grade as GradeConstant;
use App\Constants\ShiftRule as ShiftRuleConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GradeRequest extends FormRequest
{
    public function rules(): array
    {
        $grade_id = $this->route('grade');
        $company_id = app('company_id');

        // 如果是 toggle 路由，只驗證 status
        if ($this->route()->getName() === 'grades.toggle') {
            return [
                'status' => [
                    'required',
                    Rule::in(GradeConstant::STATUS_TEXT)
                ]
            ];
        }

        $rules = [
            'employment_mode'     => [
                'required',
                Rule::in(ShiftRuleConstant::EMPLOYMENT_MODE_TEXT)
            ],
            'targets'             => 'sometimes|array',
            'targets.positions'   => 'sometimes|nullable|array',
            'targets.positions.*' => [
                'numeric',
                Rule::exists('positions', 'id')->where(function ($query) use ($company_id) {
                    $query->where('company_id', $company_id)
                        ->whereNull('deleted_at');
                }),
            ],
            'targets.seniority'   => 'sometimes|nullable|int|min:0', // 傳入數字單位為"年",
            'targets.employees'   => 'sometimes|nullable|array',
            'targets.employees.*' => [
                'numeric',
                Rule::exists('employees', 'id')->where(function ($query) use ($company_id) {
                    $query->where('company_id', $company_id)
                        ->where('status', EmployeeWorkDetailConstant::STATUS_ACTIVE)
                        ->whereNull('deleted_at');
                }),
            ]
        ];

        if ($this->route()->getName() !== 'grades.filter-employees') {
            $rules['code'] = [
                'required',
                'max:30',
                Rule::unique('grades', 'code')
                    ->where(function ($query) use ($company_id) {
                        $query->where('company_id', $company_id);
                    })
                    ->ignore($grade_id)
            ];
            $rules['name'] = 'required|string|max:255';
            $rules['remarks'] = 'present|nullable|string|max:255';
        }

        return $rules;
    }
}
