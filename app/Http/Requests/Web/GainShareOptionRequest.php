<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Constants\GainShareOption as GainShareOptionConstant;

class GainShareOptionRequest extends FormRequest
{
    public function rules(): array
    {
        // 如果是 toggle 路由，只驗證 status
        if ($this->route()->getName() === 'gain-share-options.toggle') {
            return [
                'status' => ['required', Rule::in(GainShareOptionConstant::STATUS_TEXT)]
            ];
        }

        return [
            'tax_year'   => 'required|date_format:Y',
            'amount'     => 'required|numeric|min:0|max:1000000',
            'start_date' => 'required|date|date_format:Y-m-d',
            'end_date'   => 'required|date|after_or_equal:start_date',
        ];
    }
}
