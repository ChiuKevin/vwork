<?php

namespace App\Services\Web;

use App\Constants\General;
use App\Constants\SalaryAdjustment as SalaryAdjustmentConstant;
use App\Constants\SalaryType as SalaryTypeConstants;
use App\Helps\Response;
use App\Models\AuditLog;
use App\Models\Employee;
use App\Models\SalaryAdjustment;
use App\Models\SalaryRecord;
use App\Models\SalaryRule;
use App\Models\SalaryType;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SalaryAdjustmentService
{
    public function getAllRecords(array $data): JsonResponse
    {
        $company_id = app('company_id');
        $locale = app('locale');

        // 預設抓取當前年月
        $period = !empty($data['period']) ? $data['period'] : now()->format('Y-m');

        // 驗證並解析傳入的 period
        try {
            [$year, $month] = explode('-', $period);
            $year = intval($year);
            $month = intval($month);

            // 確保 year 和 month 是有效的日期
            if ($month < 1 || $month > 12 || $year < 1900 || $year > now()->year) {
                throw new Exception('Invalid period format.');
            }

            // 計算前一個月的年月
            $previousMonth = Carbon::createFromFormat('Y-m', $period)->subMonth();
            $previousYear = $previousMonth->year;
            $previousMonth = $previousMonth->month;
        } catch (Exception $e) {
            return Response::fail('Invalid period format. Expected format: YYYY-MM', 422);
        }

        $results = SalaryAdjustment::with([
            'salaryType',
            'employee',
            'employee.workDetail',
            'employee.position',
            'employee.department',
            'employee.employeeAvatar'
        ])
            ->whereHas('employee', function ($query) use ($company_id) {
                $query->where('company_id', $company_id);
            })
            ->whereYear('adjustment_date', $year)
            ->whereMonth('adjustment_date', $month)
            ->get()
            ->map(function ($record) use ($locale, $previousYear, $previousMonth) {
                // 獲取前一個月的基本薪資
                $previousSalaryRecord = SalaryRecord::where('employee_id', $record->employee_id)
                    ->whereYear('payroll_date', $previousYear)
                    ->whereMonth('payroll_date', $previousMonth)
                    ->first();

                $previousBasicSalary = $previousSalaryRecord ? $previousSalaryRecord->basic_salary : $record->employee->workDetail->basic_salary;

                return [
                    'id'                    => $record->id,
                    'employee'              => [
                        'id'     => $record->employee->id,
                        'code'   => $record->employee->code,
                        'name'   => $locale === 'zh'
                            ? "{$record->employee->last_name_zh}{$record->employee->first_name_zh}"
                            : "{$record->employee->first_name_en} {$record->employee->last_name_en}",
                        'avatar' => $record->employee->employeeAvatar->url ?? null,
                    ],
                    'employment_mode'       => $record->employee->workDetail->employment_mode,
                    'position'              => $locale === 'zh'
                        ? $record->employee->position->name_zh
                        : $record->employee->position->name_en,
                    'department'            => $locale === 'zh'
                        ? $record->employee->department->name_zh
                        : $record->employee->department->name_en,
                    'previous_basic_salary' => '$' . number_format($previousBasicSalary, 0, '.', ','),
                    'salary_type_id'        => $record->salaryType->id,
                    'salary_type'           => $record->salaryType->code === 'basic_salary' && $record->adjustment_type === 'add'
                        ? $record->salaryType->code . '_add'
                        : ($record->salaryType->code === 'basic_salary' && $record->adjustment_type === 'deduct'
                            ? $record->salaryType->code . '_deduct'
                            : $record->salaryType->code),
                    'salary_type_text'      => $record->salaryType->code === 'basic_salary' && $record->adjustment_type === 'add'
                        ? $record->salaryType->name . '(增加)'
                        : ($record->salaryType->code === 'basic_salary' && $record->adjustment_type === 'deduct'
                            ? $record->salaryType->name . '(減少)'
                            : $record->salaryType->name),
                    'adjustment_type'       => $record->adjustment_type,
                    'adjustment_value'      => $record->adjustment_value,
                    'adjustment_unit'       => $record->adjustment_unit,
                    'adjustment_date'       => $record->adjustment_date,
                    'remarks'               => $record->remarks,
                    'updated_at'            => date('Y-m-d', strtotime($record->updated_at)),
                ];
            })
            ->groupBy('employee.id')
            ->map(function ($group) {
                // 取第一筆作為主資料
                $mainRecord = $group->first();
                // 其他紀錄作為 children
                $children = $group->slice(1)->values()->all();

                if (!empty($children)) {
                    $mainRecord['children'] = $children;
                }

                return $mainRecord;
            })
            ->values();

        return Response::ok($results);
    }

    public function createRecord(array $data): JsonResponse
    {
        try {
            DB::transaction(function () use ($data) {
                $data['adjustment_type'] = SalaryAdjustmentConstant::ADJUSTMENT_TYPE[$data['adjustment_type']];
                $data['adjustment_unit'] = SalaryAdjustmentConstant::UNIT[$data['adjustment_unit']];

                SalaryAdjustment::create($data);
            });

            return Response::ok('Salary adjustment created successfully.');
        } catch (Exception $e) {
            Log::error('Failed to create salary adjustment', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to create salary adjustment: ' . $e->getMessage());
        }
    }

    public function getRecordById(string $id): JsonResponse
    {
        $locale = app('locale');

        // 首先獲取原始的 SalaryAdjustment 記錄
        $originalRecord = SalaryAdjustment::find($id);

        if (!$originalRecord) {
            return Response::fail('Salary adjustment not found.');
        }

        // 從原始記錄中獲取 employee_id 和 adjustment_date
        $employee_id = $originalRecord->employee_id;
        $adjustment_date = Carbon::parse($originalRecord->adjustment_date);
        $year = $adjustment_date->year;
        $month = $adjustment_date->month;

        // 計算前一個月的年月
        $previousMonth = $adjustment_date->subMonth();
        $previousYear = $previousMonth->year;
        $previousMonth = $previousMonth->month;

        // 查詢該員工在該月份的所有薪酬調整記錄
        $salary_adjustments = SalaryAdjustment::where('employee_id', $employee_id)
            ->whereYear('adjustment_date', $year)
            ->whereMonth('adjustment_date', $month)
            ->with([
                'salaryType',
                'employee',
                'employee.workDetail',
                'employee.position',
                'employee.department',
                'employee.employeeAvatar'
            ])
            ->get()
            ->map(function ($record) use ($locale, $previousYear, $previousMonth) {
                // 獲取前一個月的基本薪資
                $previousSalaryRecord = SalaryRecord::where('employee_id', $record->employee_id)
                    ->whereYear('payroll_date', $previousYear)
                    ->whereMonth('payroll_date', $previousMonth)
                    ->first();

                $previousBasicSalary = $previousSalaryRecord ? $previousSalaryRecord->basic_salary : $record->employee->workDetail->basic_salary;

                return [
                    'id'                    => $record->id,
                    'employee'              => [
                        'id'     => $record->employee->id,
                        'code'   => $record->employee->code,
                        'name'   => $locale === 'zh'
                            ? "{$record->employee->last_name_zh}{$record->employee->first_name_zh}"
                            : "{$record->employee->first_name_en} {$record->employee->last_name_en}",
                        'avatar' => $record->employee->employeeAvatar->url ?? null,
                    ],
                    'position'              => $locale === 'zh'
                        ? $record->employee->position->name_zh
                        : $record->employee->position->name_en,
                    'department'            => $locale === 'zh'
                        ? $record->employee->department->name_zh
                        : $record->employee->department->name_en,
                    'previous_basic_salary' => '$' . number_format($previousBasicSalary, 0, '.', ','),
                    'salary_type_id'        => $record->salaryType->id,
                    'salary_type'           => $record->salaryType->code === 'basic_salary' && $record->adjustment_type === 'add'
                        ? $record->salaryType->code . '_add'
                        : ($record->salaryType->code === 'basic_salary' && $record->adjustment_type === 'deduct'
                            ? $record->salaryType->code . '_deduct'
                            : $record->salaryType->code),
                    'salary_type_text'      => $record->salaryType->code === 'basic_salary' && $record->adjustment_type === 'add'
                        ? $record->salaryType->name . '(增加)'
                        : ($record->salaryType->code === 'basic_salary' && $record->adjustment_type === 'deduct'
                            ? $record->salaryType->name . '(減少)'
                            : $record->salaryType->name),
                    'adjustment_type'       => $record->adjustment_type,
                    'adjustment_value'      => $record->adjustment_value,
                    'adjustment_unit'       => $record->adjustment_unit,
                    'adjustment_date'       => $record->adjustment_date,
                    'remarks'               => $record->remarks,
                ];
            });

        if ($salary_adjustments->isEmpty()) {
            return Response::fail('No salary adjustments found for the specified employee and period.');
        }

        $salary_adjustment_ids = $salary_adjustments->pluck('id')->toArray();
        $audit_logs = $this->getAuditLogsForAdjustments($salary_adjustment_ids, $locale);

        return Response::ok([
            'salary_adjustments' => $salary_adjustments,
            'audit_logs'         => $audit_logs,
        ]);
    }

    public function updateRecordById(array $data, string $id): JsonResponse
    {
        $result = SalaryAdjustment::find($id);

        if (!$result) {
            return Response::fail('Salary adjustment not found.');
        }

        try {
            DB::transaction(function () use ($data, $result) {
                $data['adjustment_type'] = SalaryAdjustmentConstant::ADJUSTMENT_TYPE[$data['adjustment_type']];
                $data['adjustment_unit'] = SalaryAdjustmentConstant::UNIT[$data['adjustment_unit']];

                $result->update($data);
            });

            return Response::ok('Salary adjustment updated successfully.');
        } catch (Exception $e) {
            Log::error('Failed to update salary adjustment', ['exception' => $e, 'data' => $data]);

            return Response::fail('Failed to update salary adjustment: ' . $e->getMessage());
        }
    }

    public function filterEmployees(array $data): JsonResponse
    {
        $company_id = app('company_id');
        $locale = app('locale');
        $currentDate = Carbon::now();
        $currentYear = $currentDate->year;
        $currentMonth = $currentDate->month;

        // 先獲取所有薪酬規則
        $salary_rules = SalaryRule::where([
            'company_id' => $company_id,
            'status'     => General::ACTIVE
        ])->get();

        $all_available_salary_adjustment_types = [];

        foreach ($salary_rules as $salary_rule) {
            // 提取 statutory_salary_types 和 custom_salary_types 的 ID
            $statutoryIds = collect($salary_rule->statutory_salary_types)->flatMap(function ($item) {
                return $item;
            })->all();
            $customIds = collect($salary_rule->custom_salary_types)->flatMap(function ($item) {
                return $item;
            })->all();
            $allSalaryTypeIds = array_merge($statutoryIds, $customIds);

            $available_salary_adjustment_types = [
                'basic_salary_add'    => '基本薪金(增加)',
                'basic_salary_deduct' => '基本薪金(減少)'
            ];

            $salary_adjustment_types = SalaryType::whereNot(function ($query) {
                $query->where('category', SalaryTypeConstants::CATEGORY['basic'])
                    ->where('calculation_method', SalaryTypeConstants::CALCULATION_METHOD['with_limit'])
                    ->orWhere('code', 'basic_salary');
            })
                ->whereIn('id', $allSalaryTypeIds)
                ->where('additional_qualification', '!=', SalaryTypeConstants::ADDITIONAL_QUALIFICATION['attendance_performance'])
                ->where('calculation_method', '!=', SalaryTypeConstants::CALCULATION_METHOD['income_related'])
                ->get();

            foreach ($salary_adjustment_types as $type) {
                $available_salary_adjustment_types[$type->code] = $type->name;
            }

            $all_available_salary_adjustment_types[$salary_rule->id] = $available_salary_adjustment_types;
        }

        // 查詢本月份的調薪紀錄，並按員工分組
        $salaryAdjustments = SalaryAdjustment::whereIn('employee_id', $data)
            ->whereYear('adjustment_date', $currentYear)
            ->whereMonth('adjustment_date', $currentMonth)
            ->with([
                'salaryType',
                'employee',
                'employee.workDetail',
                'employee.position',
                'employee.department',
                'employee.employeeAvatar'
            ])
            ->get()
            ->map(function ($record) use ($currentDate, $locale, $all_available_salary_adjustment_types) {
                return [
                    'id'                                => $record->id,
                    'employee'                          => [
                        'id'     => $record->employee->id,
                        'code'   => $record->employee->code,
                        'name'   => $locale === 'zh'
                            ? "{$record->employee->last_name_zh}{$record->employee->first_name_zh}"
                            : "{$record->employee->first_name_en} {$record->employee->last_name_en}",
                        'avatar' => $record->employee->employeeAvatar->url ?? null,
                    ],
                    'position'                          => $locale === 'zh'
                        ? $record->employee->position->name_zh
                        : $record->employee->position->name_en,
                    'department'                        => $locale === 'zh'
                        ? $record->employee->department->name_zh
                        : $record->employee->department->name_en,
                    'current_basic_salary'              => '$' . number_format($record->employee->workDetail->basic_salary, 0, '.', ','),
                    'salary_type'                       => $record->salaryType->code === 'basic_salary' && $record->adjustment_type === 'add'
                        ? $record->salaryType->code . '_add'
                        : ($record->salaryType->code === 'basic_salary' && $record->adjustment_type === 'deduct'
                            ? $record->salaryType->code . '_deduct'
                            : $record->salaryType->code),
                    'salary_type_text'                  => $record->salaryType->code === 'basic_salary' && $record->adjustment_type === 'add'
                        ? $record->salaryType->name . '(增加)'
                        : ($record->salaryType->code === 'basic_salary' && $record->adjustment_type === 'deduct'
                            ? $record->salaryType->name . '(減少)'
                            : $record->salaryType->name),
                    'adjustment_type'                   => $record->adjustment_type,
                    'adjustment_value'                  => $record->adjustment_value,
                    'adjustment_unit'                   => $record->adjustment_unit,
                    'adjustment_date'                   => $record->adjustment_date,
                    'remarks'                           => $record->remarks,
                    'updated_at'                        => $record->updated_at,
                    'is_editable'                       => Carbon::parse($record->adjustment_date)->gt($currentDate),
                    'available_salary_adjustment_types' => $all_available_salary_adjustment_types[$record->employee->workDetail->salary_rule_id] ?: []
                ];
            })
            ->groupBy('employee.id');

        $result = $salaryAdjustments->map(function ($group) {
            return $group->values()->all();
        })->values()->all();

        return Response::ok($result);
    }

    public function batchUpdateSalaryAdjustments(array $data): JsonResponse
    {
        DB::beginTransaction();
        try {
            // 處理刪除操作
            if (!empty($data['del'])) {
                SalaryAdjustment::destroy($data['del']);
            }

            if (!empty($data['salary_adjustments'])) {
                foreach ($data['salary_adjustments'] as $salary_adjustment) {
                    if (isset($salary_adjustment['id'])) {
                        // 有 id 代表更新，此處無論是否前端真的有更新，都覆寫。
                        $id = $salary_adjustment['id'];
                        unset($salary_adjustment['id']); // 移除 id 以避免更新時覆蓋

                        $salary_adjustment['employee_id'] = $salary_adjustment['employee']['id'];
                        unset($salary_adjustment['employee']);

                        $salary_adjustment['adjustment_type'] = SalaryAdjustmentConstant::ADJUSTMENT_TYPE[$salary_adjustment['adjustment_type']];
                        $salary_adjustment['adjustment_unit'] = SalaryAdjustmentConstant::UNIT[$salary_adjustment['adjustment_unit']];

                        SalaryAdjustment::where('id', $id)->update($salary_adjustment);
                    } else {
                        // 若無 id 代表新增
                        $salary_adjustment['employee_id'] = $salary_adjustment['employee']['id'];
                        unset($salary_adjustment['employee']);

                        $salary_adjustment['adjustment_type'] = SalaryAdjustmentConstant::ADJUSTMENT_TYPE[$salary_adjustment['adjustment_type']];
                        $salary_adjustment['adjustment_unit'] = SalaryAdjustmentConstant::UNIT[$salary_adjustment['adjustment_unit']];

                        SalaryAdjustment::create($salary_adjustment);
                    }
                }
            }

            DB::commit();
            return Response::ok();
        } catch (Exception $e) {
            DB::rollBack();
            return Response::fail('批次操作失敗: ' . $e->getMessage());
        }
    }

    public function deleteRecordById(string $id): JsonResponse
    {
        $result = SalaryAdjustment::find($id);

        if (!$result) {
            return Response::fail('Salary adjustment not found.');
        }

        $result->delete();

        return Response::ok('Salary adjustment deleted successfully.');
    }

    private function getAuditLogsForAdjustments(array $adjustmentIds, string $locale = 'zh')
    {
        return AuditLog::whereIn('record_id', $adjustmentIds)
            ->where('table_name', 'salary_adjustments')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($log) use ($locale) {
                // 獲取員工信息
                $employee = Employee::with('employeeAvatar')->find($log->user_id);

                $employeeInfo = [
                    'id'     => $employee ? $employee->id : null,
                    'code'   => $employee ? $employee->code : null,
                    'name'   => $employee
                        ? ($locale === 'zh'
                            ? "{$employee->last_name_zh}{$employee->first_name_zh}"
                            : "{$employee->first_name_en} {$employee->last_name_en}")
                        : 'Unknown',
                    'avatar' => $employee && $employee->employeeAvatar ? $employee->employeeAvatar->url : null,
                ];

                return [
                    'employee'   => $employeeInfo,
                    'updated_at' => date('Y-m-d', strtotime($log->updated_at)),
                ];
            });
    }

    private function getAvailableSalaryAdjustmentTypes($salary_rule_id)
    {
// 提取 statutory_salary_types 和 custom_salary_types 的 ID
        $statutoryIds = collect($salaryRule->statutory_salary_types)->flatMap(function ($item) {
            return $item;
        })->all();
        $customIds = collect($salaryRule->custom_salary_types)->flatMap(function ($item) {
            return $item;
        })->all();
        $allSalaryTypeIds = array_merge($statutoryIds, $customIds);

        $available_salary_adjustment_types = [
            'basic_salary_add'    => '基本薪金(增加)',
            'basic_salary_deduct' => '基本薪金(減少)'
        ];
    }
}
