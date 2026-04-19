<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;

class ShiftRequest extends FormRequest
{
    public function rules(): array
    {
        $rules = [];

        if ($this->isMethod('GET')) {
            $rules += [
                'type'       => ['required', 'in:month,week,day'],
                'start_time' => ['required', 'date'],
                'end_time'   => ['required', 'date', 'after_or_equal:start_time'],
            ];
        }

        if ($this->isMethod('POST')) {
            $rules += [
                'date'                              => ['required', 'date_format:Y-m-d'],
                'shift_rule_times'                  => ['required', 'array'],
                'shift_rule_times.*.id'             => ['required', 'integer'],
                'shift_rule_times.*.employee_ids'   => ['required', 'array'],
                'shift_rule_times.*.employee_ids.*' => ['required', 'integer'],
            ];
        }

        return $rules;
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $companyId = app('company_id');
            $shopId = $this->route('shop');

            $isValid = DB::table('shops')
                ->where('id', $shopId)
                ->where('company_id', $companyId)
                ->exists();

            if (!$isValid) {
                $validator->errors()->add('shop_id', 'Invalid shop');
            }
        });

        if ($this->isMethod('POST')) {
            $validator->after(function ($validator) {
                $companyId = app('company_id');
                $shiftRuleTimes = $this->input('shift_rule_times', []);
                $employeeIds = collect($shiftRuleTimes)
                    ->pluck('employee_ids')
                    ->flatten()
                    ->unique()
                    ->toArray();

                $shiftRuleTimeIds = array_column($shiftRuleTimes, 'id');

                $this->validateShiftRuleTimes($validator, $companyId, $shiftRuleTimeIds);
                $this->validateEmployeeIds($validator, $companyId, $employeeIds);
            });
        }
    }

    private function validateShiftRuleTimes($validator, $companyId, $shiftRuleTimeIds): void
    {
        if (empty($shiftRuleTimeIds)) {
            return;
        }

        $validShiftRuleTimes = DB::table('shift_rule_times')
            ->join('shift_rules', 'shift_rules.id', '=', 'shift_rule_times.shift_rule_id')
            ->where('shift_rules.company_id', $companyId)
            ->whereIn('shift_rule_times.id', $shiftRuleTimeIds)
            ->pluck('shift_rule_times.id')
            ->toArray();

        $invalidShiftRuleTimeIds = array_diff($shiftRuleTimeIds, $validShiftRuleTimes);

        if (!empty($invalidShiftRuleTimeIds)) {
            $validator->errors()->add('shift_rule_times', 'Some shift_rule_times do not belong to your company: ' . implode(', ', $invalidShiftRuleTimeIds));
        }
    }

    private function validateEmployeeIds($validator, $companyId, $employeeIds): void
    {
        if (empty($employeeIds)) {
            return;
        }

        $validEmployeeIds = DB::table('employees')
            ->where('company_id', $companyId)
            ->whereIn('id', $employeeIds)
            ->pluck('id')
            ->toArray();

        $invalidEmployeeIds = array_diff($employeeIds, $validEmployeeIds);

        if (!empty($invalidEmployeeIds)) {
            $validator->errors()->add('employee_ids', 'Some employees do not belong to your company: ' . implode(', ', $invalidEmployeeIds));
        }
    }
}
