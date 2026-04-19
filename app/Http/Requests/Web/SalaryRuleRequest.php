<?php

namespace App\Http\Requests\Web;

use App\Constants\SalaryRule;
use App\Constants\SalaryType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SalaryRuleRequest extends FormRequest
{
    public function rules(): array
    {
        $salary_rule_id = $this->route('salary_rule');
        $company_id = app('company_id');

        // 如果是 toggle 路由，只驗證 status
        if ($this->route()->getName() === 'salary-rules.toggle') {
            return [
                'status' => ['required', Rule::in(SalaryRule::STATUS_TEXT)]
            ];
        }

        return [
            'code'                       => [
                'required',
                'string',
                'max:30',
                Rule::unique('salary_rules', 'code')
                    ->where(function ($query) use ($company_id) {
                        $query->where('company_id', $company_id);
                    })
                    ->ignore($salary_rule_id)
            ],
            'name'                       => 'required|string|max:255',
            'assign_by_grade'            => ['required', Rule::in(SalaryRule::ASSIGN_BY_GRADE_TEXT)],
            'statutory_salary_types'     => [
                'required',
                'array',
                function ($attribute, $value, $fail) {
                    foreach ($value as $k => $v) {
                        if (!in_array($k, SalaryType::CATEGORY_TEXT)) {
                            $fail("The key '{$k}' in {$attribute} is invalid.");
                        }
                    }
                }
            ],
            'statutory_salary_types.*'   => 'present|nullable|array',
            'statutory_salary_types.*.*' => 'integer',
            'custom_salary_types'        => [
                'required',
                'array',
                function ($attribute, $value, $fail) {
                    foreach ($value as $k => $v) {
                        if (!in_array($k, SalaryType::CATEGORY_TEXT)) {
                            $fail("The key '{$k}' in {$attribute} is invalid.");
                        }
                    }
                }
            ],
            'custom_salary_types.*'      => 'present|nullable|array',
            'custom_salary_types.*.*'    => 'integer',
            'grade_id'                   => 'present|nullable|exists:grades,id',
            'remarks'                    => 'present|nullable|string',
        ];
    }
}
