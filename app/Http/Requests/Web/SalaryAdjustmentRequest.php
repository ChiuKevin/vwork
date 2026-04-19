<?php

namespace App\Http\Requests\Web;

use App\Constants\SalaryAdjustment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SalaryAdjustmentRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'del'                                   => 'sometimes|nullable|array',
            'del.*'                                 => 'integer|exists:salary_adjustments,id',

            // 包含驗證 update 及 create 的狀況
            'salary_adjustments'                    => 'sometimes|nullable|array',
            'salary_adjustments.*.id'               => 'sometimes|integer|exists:salary_adjustments,id',
            'salary_adjustments.*.employee.id'      => 'required|exists:employees,id',
            'salary_adjustments.*.salary_type_id'   => 'required|exists:salary_types,id',
            'salary_adjustments.*.adjustment_type'  => [
                'required',
                Rule::in(SalaryAdjustment::ADJUSTMENT_TYPE_TEXT)
            ],
            'salary_adjustments.*.adjustment_value' => 'required|numeric|min:0',
            'salary_adjustments.*.adjustment_unit'  => [
                'required',
                Rule::in(SalaryAdjustment::UNIT_TEXT)
            ],
            'salary_adjustments.*.adjustment_date'  => 'required|date_format:Y-m-d',
            'salary_adjustments.*.remarks'          => 'present|nullable|string|max:255',
        ];
    }
}
