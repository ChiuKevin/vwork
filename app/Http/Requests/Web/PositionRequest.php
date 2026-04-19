<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PositionRequest extends FormRequest
{
    public function rules(): array
    {
        $position_id = $this->route('position');
        $company_id = app('company_id');

        return [
            'code'    => [
                'required',
                'max:30',
                Rule::unique('positions', 'code')
                    ->where(function ($query) use ($company_id) {
                        $query->where('company_id', $company_id);
                    })
                    ->ignore($position_id)
            ],
            'name_zh' => 'required|string|max:255',
            'name_en' => 'required|string|max:255',
        ];
    }
}
