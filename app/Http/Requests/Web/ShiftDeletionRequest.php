<?php

namespace App\Http\Requests\Web;

use App\Constants\Approval;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ShiftDeletionRequest extends FormRequest
{
    public function rules(): array
    {
        $rules = [];

        $routeName = $this->route()->getName();

        if ($routeName === 'shift-deletions.index') {
            $rules += [
                'shop_id' => ['sometimes', 'integer'],
            ];
        }

        if ($routeName === 'shift-deletions.store') {
            $rules += [
                'shift_id'    => ['required', 'integer'],
                'employee_id' => ['required', 'integer'],
            ];
        }

        if ($routeName === 'shift-deletions.approve') {
            $rules += [
                'status'           => ['required', Rule::in(Approval::STATUS_TEXT)],
                'approved_remarks' => ['present', 'nullable', 'string'],
            ];
        }

        return $rules;
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $companyId = app('company_id');
            $shopId = $this->input('shop_id');

            // 驗證shop
            if ($this->input('shop_id')) {
                $isValid = DB::table('shops')
                    ->where('id', $shopId)
                    ->where('company_id', $companyId)
                    ->exists();

                if (!$isValid) {
                    $validator->errors()->add('shop_id', 'Invalid shop');
                }
            }
        });
    }
}
