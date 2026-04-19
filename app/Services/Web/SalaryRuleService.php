<?php

namespace App\Services\Web;

use App\Constants\Employee as EmployeeConstants;
use App\Constants\SalaryRule as SalaryRuleConstant;
use App\Helps\Response;
use App\Models\Employee;
use App\Models\EmployeeWorkDetail;
use App\Models\SalaryRule;
use App\Models\SalaryType;
use App\Traits\FileTrait;
use App\Traits\FindRecordTrait;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SalaryRuleService
{
    use FileTrait;
    use FindRecordTrait;

    public function getAllRecords(): JsonResponse
    {
        $company_id = app('company_id');

        $results = SalaryRule::where([
            'company_id' => $company_id
        ])->with(['employees'])->get();

        $company_employee_count = Employee::where([
            'company_id' => app('company_id'),
            'type'       => EmployeeConstants::TYPE_EMPLOYEE,
            'status'     => EmployeeConstants::STATUS_ACTIVE,
        ])->count();

        // 從所有規則中提取出 statutory 和 custom 類型的 ID
        $all_ids = $results->flatMap(function ($result) {
            $statutory_ids = collect($result->statutory_salary_types)->flatten();
            $custom_ids = collect($result->custom_salary_types)->flatten();
            return $statutory_ids->merge($custom_ids);
        })->unique()->toArray();

        // 從 SalaryType 表查詢對應的 name
        $salary_types = SalaryType::whereIn('id', $all_ids)
            ->pluck('name', 'id')
            ->toArray();

        $results_array = $results->map(function ($result) use ($company_employee_count, $salary_types) {
            // 提取 statutory 和 custom IDs
            $statutory_ids = collect($result->statutory_salary_types)->flatten();
            $custom_ids = collect($result->custom_salary_types)->flatten();

            // 合併成一維陣列，並映射到 name
            $all_salary_types = $statutory_ids->merge($custom_ids)
                ->map(function ($id) use ($salary_types) {
                    return $salary_types[$id] ?? null; // 對應 name
                })
                ->filter() // 移除 null 值
                ->values()
                ->toArray();

            return [
                'id'             => $result->id,
                'code'           => $result->code,
                'name'           => $result->name,
                'salary_types'   => $all_salary_types,
                'employee_count' => count($result->employees) . ' / ' . $company_employee_count,
                'remarks'        => $result->remarks,
                'status'         => $result->status,
            ];
        });

        return Response::ok($results_array);
    }

    public function createRecord(array $data): JsonResponse
    {
        try {
            DB::transaction(function () use ($data) {
                $data['assign_by_grade'] = SalaryRuleConstant::ASSIGN_BY_GRADE[$data['assign_by_grade']];
                $result = SalaryRule::create($data);

                if ($data['assign_by_grade'] === 1) {
                    EmployeeWorkDetail::where('grade_id', $data['grade_id'])->update([
                        'salary_rule_id' => $result->id
                    ]);
                }
            });

            return Response::ok('Salary rule created successfully.');
        } catch (Exception $e) {
            Log::error('Failed to create salary rule', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to create salary rule: ' . $e->getMessage());
        }
    }

    public function getRecordById(string $id): JsonResponse
    {
        $result = $this->findRecordById(SalaryRule::class, $id, false)
            ->makeHidden('company_id');

        return Response::ok($result);
    }

    public function updateRecordById(array $data, string $id): JsonResponse
    {
        $result = $this->findRecordById(SalaryRule::class, $id, false);

        try {
            DB::transaction(function () use ($data, $result) {
                $data['assign_by_grade'] = SalaryRuleConstant::ASSIGN_BY_GRADE[$data['assign_by_grade']];
                $result->update($data);

                if ($data['assign_by_grade'] === 1) {
                    EmployeeWorkDetail::where('grade_id', $data['grade_id'])->update([
                        'salary_rule_id' => $result->id
                    ]);
                }
            });

            return Response::ok('Salary rule updated successfully.');
        } catch (Exception $e) {
            Log::error('Failed to update salary rule', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update salary rule: ' . $e->getMessage());
        }
    }

    public function toggleRecord(array $data, string $id): JsonResponse
    {
        $result = $this->findRecordById(SalaryRule::class, $id, false);
        $data['status'] = SalaryRuleConstant::STATUS[$data['status']];

        $result->update($data);

        return Response::ok('Salary rule updated successfully.');
    }
}
