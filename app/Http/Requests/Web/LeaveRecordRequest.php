<?php

namespace App\Http\Requests\Web;

use App\Constants\LeaveRecord;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LeaveRecordRequest extends FormRequest
{
    public function rules(): array
    {
        switch ($this->method()) {
            case 'GET':
                return $this->getRules();
                break;
            case 'POST':
                return $this->postRules();
                break;
            case 'PUT':
                return $this->putRules();
                break;
        }
    }

    private function getRules(): array
    {
        return [
            'type'   => ['sometimes', 'string', Rule::in(LeaveRecord::TYPE_TEXT)],
            'status' => ['sometimes', 'string', Rule::in(LeaveRecord::STATUS_TEXT)],
        ];
    }

    private function postRules(): array
    {
        return [
            'employee_id'      => ['required', 'int', 'exists:employees,id'],
            'holiday_rule_id'  => ['required', 'int', 'exists:holiday_rules,id'],
            'type'             => ['required', 'string', Rule::in(LeaveRecord::TYPE_TEXT)],
            'start_at'         => ['required', 'date_format:Y-m-d H:i:s', 'after_or_equal:now'],
            'end_at'           => ['required', 'date_format:Y-m-d H:i:s', 'after:start_at'],
            'leave_file_ids'   => ['sometimes', 'array', 'min:1'],
            'leave_file_ids.*' => ['required', 'int'],
            'remarks'          => ['present', 'nullable', 'string']
        ];
    }

    private function putRules(): array
    {
        return [
            'status'   => ['required', 'string', Rule::in(LeaveRecord::STATUS_TEXT)],
            'comments' => ['sometimes', 'nullable', 'string']
        ];
    }
}
