<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ExpenseTypeRequest extends FormRequest
{
    public function rules(): array
    {
        $expense_type_id = $this->route('expense_type');
        $company_id = app('company_id');

        return [
            'code'    => [
                'required',
                'string',
                'max:30',
                Rule::unique('expense_types', 'code')
                    ->where(function ($query) use ($company_id) {
                        $query->where('company_id', $company_id);
                    })
                    ->ignore($expense_type_id)
            ],
            'name'    => 'required|string|max:255',
            'remarks' => 'present|nullable|string',
        ];
    }
}
