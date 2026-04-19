<?php

namespace App\Http\Requests\Web;

use App\Constants\ShiftRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ShiftRuleRequest extends FormRequest
{
    public function rules(): array
    {
        $rules = [
            'type'                 => ['required', Rule::in(ShiftRule::TYPE_TEXT)],
            'employment_mode'      => ['required', 'array', Rule::in(ShiftRule::EMPLOYMENT_MODE_TEXT)],
            'shift_mode'           => ['required', 'array', Rule::in(ShiftRule::SHIFT_MODE_TEXT)],
            'public_holiday_bonus' => ['required', 'numeric', 'between:0,999.99'],
            'shift_time_ids'       => [
                'required',
                'array',
                'min:1',
                function ($attribute, $value, $fail) {
                    $companyId = app('company_id');

                    $count = DB::table('shift_times')
                        ->whereIn('id', $value)
                        ->where('company_id', $companyId)
                        ->count();

                    if ($count !== count($value)) {
                        $fail('shift_time_ids are invalid ');
                    }
                }
            ],
            'shift_time_ids.*' => ['required', 'integer', 'distinct', 'min:1'],
        ];

        if ($this->isMethod('PUT')) {
            $rules['status'] = ['required', Rule::in(ShiftRule::STATUS_TEXT)];
        }

        return $rules;
    }
}
