<?php

namespace App\Services\Web;

use App\Constants\Grade as GradeConstants;
use App\Constants\Employee as EmployeeConstants;
use App\Constants\ShiftRule as ShiftRuleConstants;
use App\Helps\Response;
use App\Models\Employee;
use App\Models\EmployeeWorkDetail;
use App\Models\Grade;
use App\Models\Position;
use App\Traits\FileTrait;
use App\Traits\FindRecordTrait;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class GradeService
{
    use FileTrait;
    use FindRecordTrait;

    public function getAllRecords(): JsonResponse
    {
        $company_id = app('company_id');

        $grades = Grade::where([
            'company_id' => $company_id
        ])->withCount('employees')
            ->with([
                'employees.employeeAvatar'
            ])->get();

        $total_employees_count = $grades->sum('employees_count');

        $results = $grades->map(function ($record) use ($total_employees_count) {
            $employee_avatars = $record->employees->pluck('employeeAvatar.url')->filter()->toArray();

            return [
                'id'               => $record->id,
                'code'             => $record->code,
                'name'             => $record->name,
                'employees_count'  => $record->employees_count . ' / ' . $total_employees_count,
                'employee_avatars' => $employee_avatars,
                'remarks'          => $record->remarks,
                'status'           => $record->status,
            ];
        });

        return Response::ok($results);
    }

    public function createRecord(array $data)
    {
        try {
            DB::transaction(function () use ($data) {
                $data['employment_mode'] = ShiftRuleConstants::EMPLOYMENT_MODE[$data['employment_mode']];

                $grade = Grade::create($data);

                if (!empty($data['targets']['positions'])) {
                    // 一次性獲取所有相關的 Position
                    $positions = Position::whereIn('id', $data['targets']['positions'])->get();

                    // 獲取所有這些職位下的員工 ID
                    $allPositionEmployees = $positions->flatMap(function ($position) {
                        return $position->employees->pluck('id');
                    })->unique()->toArray();

                    // 一次性查詢所有相關的員工及其工作細節的 ID，並添加 employment_mode 條件
                    $workDetailIds = Employee::with('workDetail')
                        ->whereIn('id', $allPositionEmployees)
                        ->whereHas('workDetail', function ($query) use ($data) {
                            $query->where('employment_mode', $data['employment_mode']);
                        })
                        ->get()
                        ->pluck('workDetail.id');

                    // 一次性更新所有相關的工作細節
                    EmployeeWorkDetail::whereIn('id', $workDetailIds)
                        ->where('employment_mode', $data['employment_mode'])
                        ->update(['grade_id' => $grade->id]);
                }

                if (!empty($data['targets']['seniority'])) {
                    $seniorityMonths = $data['targets']['seniority'] * 12; // 將年轉換為月

                    EmployeeWorkDetail::whereHas('employee', function ($query) use ($seniorityMonths, $grade) {
                        $query->whereRaw('TIMESTAMPDIFF(MONTH, employee_work_details.join_date, NOW()) >= ?', [$seniorityMonths])
                            ->where('company_id', $grade->company_id)
                            ->where('status', EmployeeConstants::STATUS_ACTIVE);
                    })
                        ->where('employment_mode', $data['employment_mode']) // 添加 employment_mode 條件
                        ->update(['grade_id' => $grade->id]);
                }

                if (!empty($data['targets']['employees'])) {
                    EmployeeWorkDetail::whereIn('employee_id', $data['targets']['employees'])
                        ->where('employment_mode', $data['employment_mode']) // 添加 employment_mode 條件
                        ->update(['grade_id' => $grade->id]);
                }

                DB::commit();
            });

            return Response::ok('Grade created successfully.');
        } catch (Exception $e) {
            Log::error('Failed to create grade', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to create grade.');
        }
    }

    public function getRecordById(string $id): JsonResponse
    {
        $locale = app('locale');
        $result = $this->findRecordById(Grade::class, $id, false)
            ->loadCount('employees')
            ->load([
                'employees',
                'employees.employeeAvatar',
                'employees.position'
            ])
            ->makeHidden('company_id');

        $formattedEmployees = $result->employees->map(function ($employee) use ($locale) {
            return [
                'id'       => $employee->id,
                'name'     => $locale === 'zh'
                    ? "{$employee->last_name_zh}{$employee->first_name_zh}"
                    : "{$employee->first_name_en} {$employee->last_name_en}",
                'avatar'   => $employee->employeeAvatar ? $employee->employeeAvatar->url : null,
                'position' => $locale === 'zh'
                    ? $employee->position->name_zh
                    : $employee->position->name_en,
            ];
        });

        $responseData = $result->toArray();
        $responseData['employees'] = $formattedEmployees;

        return Response::ok($responseData);
    }

    public function updateRecordById(array $data, string $id): JsonResponse
    {
        $grade = $this->findRecordById(Grade::class, $id, false);
        try {
            DB::transaction(function () use ($data, $grade) {
                $data['employment_mode'] = ShiftRuleConstants::EMPLOYMENT_MODE[$data['employment_mode']];

                $grade->update($data);

                if (!empty($data['targets']['positions'])) {
                    // 一次性獲取所有相關的 Position
                    $positions = Position::whereIn('id', $data['targets']['positions'])->get();

                    // 獲取所有這些職位下的員工 ID
                    $allPositionEmployees = $positions->flatMap(function ($position) {
                        return $position->employees->pluck('id');
                    })->unique()->toArray();

                    // 一次性查詢所有相關的員工及其工作細節的 ID，並添加 employment_mode 條件
                    $workDetailIds = Employee::with('workDetail')
                        ->whereIn('id', $allPositionEmployees)
                        ->whereHas('workDetail', function ($query) use ($data) {
                            $query->where('employment_mode', $data['employment_mode']);
                        })
                        ->get()
                        ->pluck('workDetail.id');

                    // 一次性更新所有相關的工作細節
                    EmployeeWorkDetail::whereIn('id', $workDetailIds)
                        ->where('employment_mode', $data['employment_mode'])
                        ->update(['grade_id' => $grade->id]);
                }

                if (!empty($data['targets']['seniority'])) {
                    $seniorityMonths = $data['targets']['seniority'] * 12; // 將年轉換為月

                    EmployeeWorkDetail::whereHas('employee', function ($query) use ($seniorityMonths, $grade) {
                        $query->whereRaw('TIMESTAMPDIFF(MONTH, employee_work_details.join_date, NOW()) >= ?', [$seniorityMonths])
                            ->where('company_id', $grade->company_id)
                            ->where('status', EmployeeConstants::STATUS_ACTIVE);
                    })
                        ->where('employment_mode', $data['employment_mode']) // 添加 employment_mode 條件
                        ->update(['grade_id' => $grade->id]);
                }

                if (!empty($data['targets']['employees'])) {
                    EmployeeWorkDetail::whereIn('employee_id', $data['targets']['employees'])
                        ->where('employment_mode', $data['employment_mode']) // 添加 employment_mode 條件
                        ->update(['grade_id' => $grade->id]);
                }

                DB::commit();
            });

            return Response::ok('Grade updated successfully.');
        } catch (Exception $e) {
            Log::error('Failed to update grade', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update grade.');
        }
    }

    public function toggleRecord(array $data, string $id): JsonResponse
    {
        $result = $this->findRecordById(Grade::class, $id, false);
        $data['status'] = GradeConstants::STATUS[$data['status']];

        $result->update($data);

        return Response::ok('Grade updated successfully.');
    }

    public function filterEmployeesByConditions(array $data): JsonResponse
    {
        $employmentMode = $data['employment_mode'];
        $targets = $data['targets'];
        $company_id = app('company_id');

        // 開始從 Employee 模型進行查詢
        $baseQuery = Employee::where('company_id', $company_id)
            ->where('status', EmployeeConstants::STATUS_ACTIVE)
            ->whereHas('workDetail', function ($workDetailQuery) use ($employmentMode) {
                $workDetailQuery->where('employment_mode', ShiftRuleConstants::EMPLOYMENT_MODE[$employmentMode]);
            });

        // 條件1：employment_mode 符合且 positions在清單中
        $condition1 = clone $baseQuery;
        if (!empty($targets['positions'])) {
            $positions = Position::whereIn('id', $targets['positions'])->get();
            $allPositionEmployees = $positions->flatMap(function ($position) {
                return $position->employees->pluck('id');
            })->unique()->toArray();
            $condition1->whereIn('id', $allPositionEmployees);
        } else {
            $condition1->where('id', 0); // 設置一個不會匹配到的條件，確保如果沒有 positions 條件時，這個查詢結果為空
        }

        // 條件2：employment_mode 符合且 年資有在seniority 以上
        $condition2 = clone $baseQuery;
        if (!empty($targets['seniority'])) {
            $seniorityMonths = $targets['seniority'] * 12; // 將年轉換為月
            $condition2->whereHas('workDetail', function ($workDetailQuery) use ($seniorityMonths) {
                $workDetailQuery->whereRaw('TIMESTAMPDIFF(MONTH, join_date, NOW()) >= ?', [$seniorityMonths]);
            });
        } else {
            $condition2->where('id', 0); // 同樣設置一個不會匹配到的條件
        }

        // 條件3：指定員工編號 employees 裡面的id
        $condition3 = clone $baseQuery;
        if (!empty($targets['employees'])) {
            $condition3->whereIn('id', $targets['employees']);
        } else {
            $condition3->where('id', 0); // 同樣設置一個不會匹配到的條件
        }

        // 合併所有條件結果並去重
        $employees = $condition1->union($condition2)->union($condition3)
            ->with('workDetail', 'employeeAvatar', 'position')
            ->get()
            ->unique('id')
            ->map(function ($employee) {
                return [
                    'id'       => $employee->id,
                    'name'     => app('locale') === 'zh'
                        ? "{$employee->last_name_zh}{$employee->first_name_zh}"
                        : "{$employee->first_name_en} {$employee->last_name_en}",
                    'avatar'   => $employee->employeeAvatar->url ?? null,
                    'position' => app('locale') === 'zh'
                        ? $employee->position->name_zh
                        : $employee->position->name_en,
                ];
            });

        return Response::ok($employees);
    }
}
