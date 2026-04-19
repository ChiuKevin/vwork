<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Constants\BankInfo as BankInfoConstants;

class BankInfoRequest extends FormRequest
{
    public function rules(): array
    {
        $rules = [
            'bank_code'      => ['required', Rule::in(BankInfoConstants::BANK_CODE_TEXT)],
            'account_name'   => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
            'remarks'        => 'present|nullable|string',
        ];

        if ($this->isMethod('PUT')) {
            $rules['bank_file_id'] = 'sometimes|required|int';
        }

        return $rules;
    }
}
