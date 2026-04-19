<?php

namespace App\Http\Requests\App;

use App\Constants\Approval as ApprovalConstant;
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
                'actual_amount_paid' => 'sometimes|numeric|min:0',
                'comments'           => 'sometimes|nullable|string'
            ];
        }

        if ($this->route()->getName() === 'expense-records.batch-approve') {
            return [
                'ids'      => 'required|array',
                'ids.*'    => 'required|exists:expense_records,id',
                'status'   => [
                    'required',
                    Rule::in([ApprovalConstant::STATUS_TEXT[ApprovalConstant::STATUS_APPROVED], ApprovalConstant::STATUS_TEXT[ApprovalConstant::STATUS_REJECTED]])
                ],
                'comments' => 'sometimes|nullable|string'
            ];
        }

        return [
            'type'                    => [
                'required',
                Rule::exists('expense_types', 'id')->where(function ($query) use ($company_id) {
                    $query->where('company_id', $company_id);
                }),
            ],
            'name'                    => 'required|string',
            'expense_amount'          => 'required|numeric|min:0',
            'payment_date'            => 'required|date|date_format:Y-m-d',
            'reason'                  => 'present|nullable|string',
            'expense_receipt_files'   => 'sometimes|nullable|array',
            'expense_receipt_files.*' => 'sometimes|required|exists:files,id'
        ];
    }
}
