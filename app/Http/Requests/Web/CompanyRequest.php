<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CompanyRequest extends FormRequest
{
    public function rules()
    {
        if ($this->method() === 'PUT') {
            $id = app('company_id');
            return [
                'name_zh'             => 'required|string',
                'name_en'             => 'required|string',
                'address_zh'          => 'required|string',
                'address_en'          => 'required|string',
                'phone_country_code'  => 'required|string',
                'phone'               => [
                    'required',
                    'string',
                    'max:20',
                    Rule::unique('companies', 'phone')->ignore($id)
                ],
                'fax_country_code'    => 'present|nullable|string',
                'fax'                 => [
                    'present',
                    'nullable',
                    'string',
                    'max:20',
                    Rule::unique('companies', 'fax')->ignore($id)
                ],
                'email'               => [
                    'required',
                    'email',
                    Rule::unique('companies', 'email')->ignore($id)
                ],
                'established_date'    => 'required|date_format:Y-m-d',
                'registered_location' => 'required|string',
                'br_number'           => [
                    'required',
                    'string',
                    Rule::unique('companies', 'br_number')->ignore($id)
                ],
                'ci_number'           => [
                    'required',
                    'string',
                    Rule::unique('companies', 'ci_number')->ignore($id)
                ],
                'tax_number'          => [
                    'present',
                    'nullable',
                    'string',
                    Rule::unique('companies', 'tax_number')->ignore($id)
                ],
                'remarks'             => 'present|nullable|string',
                'logo_id'             => 'sometimes|required|int',
                'stamp_id'            => 'sometimes|required|int',
                'signature_id'        => 'sometimes|required|int',
            ];
        }
    }
}
