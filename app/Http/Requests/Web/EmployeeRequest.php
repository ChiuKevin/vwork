<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Constants\BankInfo;
use App\Constants\Employee;
use App\Constants\EmployeeEmergencyContact;
use App\Constants\EmployeeSelection;

class EmployeeRequest extends FormRequest
{
    public function rules(): array
    {
        $company_id = app('company_id');

        if ($this->route()->getName() == 'employees.selectable') {
            return [
                'department' => [
                    'sometimes',
                    'nullable',
                    'integer',
                    Rule::exists('departments', 'id')->where(function ($query) use ($company_id) {
                        $query->where('company_id', $company_id);
                    }),
                ],
                'position'   => [
                    'sometimes',
                    'nullable',
                    'integer',
                    Rule::exists('positions', 'id')->where(function ($query) use ($company_id) {
                        $query->where('company_id', $company_id);
                    }),
                ],
                'grade'      => [
                    'sometimes',
                    'nullable',
                    'integer',
                    Rule::exists('grades', 'id')->where(function ($query) use ($company_id) {
                        $query->where('company_id', $company_id);
                    }),
                ],
                'shop'       => [
                    'sometimes',
                    'nullable',
                    'integer',
                    Rule::exists('shops', 'id')->where(function ($query) use ($company_id) {
                        $query->where('company_id', $company_id);
                    }),
                ],
            ];
        }

        $employee_id = $this->route('employee_id');

        $rules = [
            'code'                                    => [
                'required',
                'max:30',
                Rule::unique('employees', 'code')
                    ->where(function ($query) use ($company_id) {
                        $query->where('company_id', $company_id);
                    })
                    ->ignore($employee_id),
            ],
            'nickname'                                => 'required|string|max:30',
            'last_name_zh'                            => 'required|string|max:30',
            'first_name_zh'                           => 'required|string|max:30',
            'last_name_en'                            => 'required|string|max:30',
            'first_name_en'                           => 'required|string|max:30',
            'gender'                                  => ['required', Rule::in(Employee::GENDER_TEXT)],
            'salutation'                              => ['required', Rule::in(Employee::SALUTATION_TEXT)],
            'birth_date'                              => 'required|date_format:Y-m-d',
            'birth_place'                             => ['required', Rule::in(Employee::BIRTH_PLACE_TEXT)],
            'identity'                                => ['required', Rule::in(Employee::IDENTITY_TEXT)],
            'identity_number'                         => 'required|string|max:30',
            'passport_issue_place'                    => 'sometimes|nullable|string|max:255',
            'address_zh'                              => 'required|string|max:255',
            'address_en'                              => 'required|string|max:255',
            'contact_address_zh'                      => 'required|string|max:255',
            'contact_address_en'                      => 'required|string|max:255',
            'phone_country_code'                      => 'required|string|max:10',
            'phone'                                   => 'required|string|max:20',
            'personal_email'                          => 'required|email',
            'marital_status'                          => ['required', Rule::in(Employee::MARITAL_STATUS_TEXT)],
            'spouse_last_name_zh'                     => 'sometimes|nullable|string|max:30',
            'spouse_first_name_zh'                    => 'sometimes|nullable|string|max:30',
            'spouse_last_name_en'                     => 'sometimes|nullable|string|max:30',
            'spouse_first_name_en'                    => 'sometimes|nullable|string|max:30',
            'spouse_identity'                         => ['sometimes', Rule::in(Employee::IDENTITY_TEXT)],
            'spouse_identity_number'                  => 'sometimes|nullable|string|max:30',
            'spouse_passport_issue_place'             => 'sometimes|nullable|string|max:30',
            'remarks'                                 => 'present|nullable|string|max:255',
            'emergency_contacts'                      => 'required|array|min:1|max:3',
            'emergency_contacts.0.name_zh'            => 'required|string|max:30',
            'emergency_contacts.0.name_en'            => 'required|string|max:30',
            'emergency_contacts.0.relationship'       => ['required', Rule::in(EmployeeEmergencyContact::RELATIONSHIP_TEXT)],
            'emergency_contacts.0.phone_country_code' => 'required|string|max:10',
            'emergency_contacts.0.phone'              => 'required|string|max:20',
            'emergency_contacts.*.name_zh'            => 'sometimes|nullable|string|max:30',
            'emergency_contacts.*.name_en'            => 'sometimes|nullable|string|max:30',
            'emergency_contacts.*.relationship'       => ['sometimes', 'nullable', Rule::in(EmployeeEmergencyContact::RELATIONSHIP_TEXT)],
            'emergency_contacts.*.phone_country_code' => 'sometimes|nullable|string|max:10',
            'emergency_contacts.*.phone'              => 'sometimes|nullable|string|max:20',
            'banks'                                   => 'required|array|min:1|max:1',
            'banks.*.bank_code'                       => ['required', Rule::in(BankInfo::BANK_CODE_TEXT)],
            'banks.*.account_name'                    => 'required|string|max:30',
            'banks.*.account_number'                  => 'required|string|max:30',
            'language_ids'                            => [
                'present', 'nullable', 'array',
                function ($attribute, $value, $fail) {
                    // 獲取允許的語言選項
                    $allowed_languages = array_keys(EmployeeSelection::LANGUAGE_ARRAY);

                    // 確保所有選項都在允許的語言列表中
                    foreach ($value as $language) {
                        if (!in_array($language, $allowed_languages, true)) {
                            $fail("The language_ids array contains an invalid value: $language.");
                        }
                    }
                },
            ],
            'language_other_remarks'                  => [
                'present', 'nullable', 'string',
                // 當 language_ids 包含 'other' 時，此欄位必填
                Rule::requiredIf(function () {
                    return in_array('other', $this->input('language_ids', []), true);
                }),
            ],
        ];

//        if ($this->isMethod('PUT')) {
        $rules['pic_id'] = 'sometimes|required|int';
        $rules['identity_file_ids'] = 'sometimes|present|nullable|array';
        $rules['identity_files_ids.*'] = 'sometimes|required|exists:files,id';
//        }

        return $rules;
    }
}
