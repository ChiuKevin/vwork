<?php

namespace App\Http\Requests\Web;

use App\Constants\Employee;
use App\Constants\EmployeeEmergencyContact;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EmployerRequest extends FormRequest
{
    public function rules(): array
    {
        $employer_id = $this->route('employer');

        $rules = [
            'code'                                    => ['required', 'max:30', Rule::unique('employees', 'code')->ignore($employer_id)],
            'nickname'                                => 'required|string|max:30',
            'last_name_zh'                            => 'required|string|max:30',
            'first_name_zh'                           => 'required|string|max:30',
            'last_name_en'                            => 'nullable|string|max:30',
            'first_name_en'                           => 'nullable|string|max:30',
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
        ];

        if ($this->isMethod('PUT')) {
            $rules['pic_id'] = 'sometimes|required|int';
            $rules['identity_file_ids'] = 'sometimes|present|nullable|array';
            $rules['identity_file_ids.*'] = 'sometimes|required|exists:files,id';
            $rules['file_ids'] = 'sometimes|present|nullable|array';
            $rules['file_ids.*'] = 'sometimes|required|exists:files,id';
        }

        return $rules;
    }
}
