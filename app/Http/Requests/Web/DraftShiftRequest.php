<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class DraftShiftRequest extends FormRequest
{
    public function rules(): array
    {
        $rules = [];

        $routeName = $this->route()->getName();

        if ($routeName === 'draft-shifts.index') {
            $rules += [
                'type'       => ['required', 'in:month,week,day'],
                'start_time' => ['required', 'date'],
                'end_time'   => ['required', 'date', 'after_or_equal:start_time'],
            ];
        }

        if ($routeName === 'draft-shifts.store') {
            $rules += [
                'date' => [
                    'required',
                    'date_format:Y-m-d',
                    'after:' . now()->startOfMonth()->subDay()->toDateString(),
                ],
                'shift_rule_time_id' => ['required', 'int'],
            ];
        }

        if ($routeName === 'draft-shift.get') {
            $rules += [
                'date'          => ['required', 'date'],
                'shift_time_id' => ['required', 'integer'],
            ];
        }

        if ($routeName === 'draft-shifts.employee.update') {
            $rules += [
                'employee_ids'   => ['present', 'array'],
                'employee_ids.*' => ['integer'],
            ];
        }

        if ($routeName === 'draft-shifts.employee.delete') {
            $rules += [
                'employee_id'   => ['required', 'integer']
            ];
        }

        return $rules;
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $companyId = app('company_id');
            $shopId = $this->route('shop');

            // 驗證shop
            $isValid = DB::table('shops')
                ->where('id', $shopId)
                ->where('company_id', $companyId)
                ->exists();

            if (!$isValid) {
                $validator->errors()->add('shop_id', 'Invalid shop');
            }

            // 驗證shift_time_id
            if ($this->input('shift_time_id')) {
                $isValid = DB::table('shift_times')
                    ->where([['company_id', $companyId], ['id', $this->input('shift_time_id')]])
                    ->exists();

                if (!$isValid) {
                    $validator->errors()->add('shift_time_id', 'Invalid shift rule time');
                }
            }
        });
    }
}
