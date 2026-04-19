<?php

namespace App\Services\App;

use App\Helps\Response;
use App\Models\Department;
use App\Traits\FindRecordTrait;
use Illuminate\Http\JsonResponse;

class DepartmentService
{
    use FindRecordTrait;

    public function getDepartmentEmployees(string $id): JsonResponse
    {
        $department = $this->findRecordById(Department::class, $id)
            ->load([
                'employees',
                'employees.employeeAvatar',
                'employees.position',
                'employees.workDetail',
            ]);

        $name_field = app('locale') === 'zh' ? 'name_zh' : 'name_en';

        $department_employees = $department->employees->map(function ($employee) use ($department, $name_field) {
            return [
                'id'         => $employee->id,
                'name'       => app('locale') === 'zh'
                    ? "{$employee->last_name_zh}{$employee->first_name_zh}"
                    : "{$employee->first_name_en} {$employee->last_name_en}",
                'code'       => $employee->code,
                'avatar'     => $employee->employeeAvatar,
                'position'   => $department->$name_field . ' - ' . $employee->position->$name_field,
                'work_email' => $employee->workDetail->work_email,
            ];
        });

        return Response::ok($department_employees);
    }
}
