<?php

namespace App\Http\Requests\Web;

use App\Constants\Approval as ApprovalConstant;
use App\Constants\EmployeeWorkDetail as EmployeeWorkDetailConstant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExpenseRecordRequest extends FormRequest
{
    public function rules(): array
    {
        $company_id = app('company_id');

        if ($this->route()->getName() === 'expense-records.approve') {
            return [
                'status'             => [
                    'required',
                    Rule::in([ApprovalConstant::STATUS_TEXT[ApprovalConstant::STATUS_APPROVED], ApprovalConstant::STATUS_TEXT[ApprovalConstant::STATUS_REJECTED]])
                ],
                'actual_amount_paid' => 'required|numeric|min:0',
                'comments'           => 'present|nullable|string'
            ];
        }

        return [
            'employee_id'             => [
                'required',
                'numeric',
                Rule::exists('employees', 'id')->where(function ($query) use ($company_id) {
                    $query->where('company_id', $company_id)
                        ->where('status', EmployeeWorkDetailConstant::STATUS_ACTIVE)
                        ->whereNull('deleted_at');
                }),
            ],
            'payment_date'            => 'required|date|date_format:Y-m-d',
            'type'                    => [
                'required',
                Rule::exists('expense_types', 'id')->where(function ($query) use ($company_id) {
                    $query->where('company_id', $company_id);
                }),
            ],
            'name'                    => 'required|string',
            'expense_amount'          => 'required|numeric|min:0',
            'reason'                  => 'present|nullable|string',
            'expense_receipt_files'   => 'sometimes|nullable|array',
            'expense_receipt_files.*' => 'sometimes|required|exists:files,id'
        ];
    }
}
