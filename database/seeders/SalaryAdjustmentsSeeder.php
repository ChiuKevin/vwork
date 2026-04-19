<?php

namespace Database\Seeders;

use App\Constants\Employee as EmployeeConstants;
use App\Constants\SalaryType as SalaryTypeConstant;
use App\Models\SalaryType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class SalaryAdjustmentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = DB::table('employees')
            ->where([
                'type'   => EmployeeConstants::TYPE['employee'],
                'status' => EmployeeConstants::STATUS['active'],
            ])
            ->get();

        // 獲取所有公司的基本薪金類型
        $allBasicSalaryTypes = SalaryType::where('code', 'basic_salary')
            ->get()
            ->groupBy('company_id');

        // 獲取所有公司的其他可選類型
        $allSalaryTypes = SalaryType::whereNot(function ($query) {
            $query->where('category', SalaryTypeConstant::CATEGORY['basic'])
                ->where('calculation_method', SalaryTypeConstant::CALCULATION_METHOD['with_limit'])
                ->orWhere('code', 'basic_salary');
        })
            ->where('additional_qualification', '!=', SalaryTypeConstant::ADDITIONAL_QUALIFICATION['attendance_performance'])
            ->where('calculation_method', '!=', SalaryTypeConstant::CALCULATION_METHOD['income_related'])
            ->get()
            ->groupBy('company_id');

        $batch_size = 1000; // 每次插入1000筆
        $records = [];

        $months = range(0, 11); // 過去12個月
        foreach ($employees as $employee) {
            // 用來存儲每個員工已使用的薪資類型ID
            $usedSalaryTypes = new Collection();

            $basicSalaryType = $allBasicSalaryTypes[$employee->company_id]->first();

            foreach ($months as $month) {
                if ($basicSalaryType) {
                    // 隨機決定調薪類型（增加或減少）
                    $adjustmentType = rand(1, 2); // 1 表示增加，2 表示減少

                    // 隨機決定調薪單位（% 或 $）
                    $adjustmentUnit = rand(0, 1); // 0 表示%，1 表示$

                    // 根據單位隨機生成調薪值
                    if ($adjustmentUnit == 0) {
                        // 如果是百分比，生成5到20之間的數值
                        $adjustmentValue = rand(5, 20);
                    } else {
                        // 如果是固定金額，生成100.00到10000.00之間的數值
                        $adjustmentValue = rand(10000, 1000000) / 100;
                    }

                    // 生成調薪生效日期，這裡特別處理當月
                    if ($month == 0) {
                        // 當月的日期隨機分配在當月的範圍內
                        $currentMonthDays = Carbon::now()->daysInMonth;
                        $adjustmentDate = Carbon::now()->startOfMonth()->addDays(rand(0, $currentMonthDays - 1));
                        // 確保有一部分是未來的日期，一部分是過去的
                        if ($adjustmentDate->isPast()) {
                            // 如果是過去的日期，保持不變
                        } else {
                            // 如果是未來的日期，隨機決定是否保持或變為過去
                            if (rand(0, 1)) {
                                $adjustmentDate->subDays(rand(0, Carbon::now()->day - 1));
                            }
                        }
                    } else {
                        // 其他月份保持原來的邏輯
                        $adjustmentDate = Carbon::now()->subMonths($month)->startOfMonth()->addDays(rand(0, 28));
                    }
                    $adjustmentDate = $adjustmentDate->toDateString();

                    // 創建基本薪金的調薪紀錄
                    $records[] = [
                        'employee_id'      => $employee->id,
                        'salary_type_id'   => $basicSalaryType->id,
                        'adjustment_type'  => $adjustmentType,
                        'adjustment_value' => $adjustmentValue,
                        'adjustment_unit'  => $adjustmentUnit,
                        'adjustment_date'  => $adjustmentDate,
                        'remarks'          => '',
                    ];

                    // 將基本薪金類型添加到已使用列表中
                    $usedSalaryTypes->push($basicSalaryType->id);
                }

                // 隨機生成若干調薪紀錄
                $numberOfAdjustments = rand(1, 3); // 每個員工另外隨機1到3條調薪紀錄

                for ($i = 0; $i < $numberOfAdjustments; $i++) {
                    $availableSalaryTypes = $allSalaryTypes[$employee->company_id]->whereNotIn('id', $usedSalaryTypes->toArray())->shuffle();
                    $salaryType = $availableSalaryTypes->first();

                    if ($salaryType) {
                        // 將選中的薪資類型添加到已使用列表中
                        $usedSalaryTypes->push($salaryType->id);

                        $adjustmentType = $salaryType->category === 'deduct' ? 2 : 1; // 1 表示增加，2 表示減少

                        $adjustmentValue = $salaryType->code === 'double_salary' ? 200 : rand(10000, 1000000) / 100; // 隨機生成100.00到10000.00之間的值

                        $adjustmentUnit = $salaryType->code === 'double_salary' ? 0 : 1; // 0 表示%，1 表示$

                        // 隨機生成調薪生效日期
                        if ($month == 0) {
                            $currentMonthDays = Carbon::now()->daysInMonth;
                            $adjustmentDate = Carbon::now()->startOfMonth()->addDays(rand(0, $currentMonthDays - 1));
                            // 確保有一部分是未來的日期，一部分是過去的
                            if ($adjustmentDate->isPast()) {
                                // 如果是過去的日期，保持不變
                            } else {
                                // 如果是未來的日期，隨機決定是否保持或變為過去
                                if (rand(0, 1)) {
                                    $adjustmentDate->subDays(rand(0, Carbon::now()->day - 1));
                                }
                            }
                        } else {
                            $adjustmentDate = Carbon::now()->subMonths($month);
                        }
                        $adjustmentDate = $adjustmentDate->toDateString();

                        // 創建調薪紀錄
                        $records[] = [
                            'employee_id'      => $employee->id,
                            'salary_type_id'   => $salaryType->id,
                            'adjustment_type'  => $adjustmentType,
                            'adjustment_value' => $adjustmentValue,
                            'adjustment_unit'  => $adjustmentUnit,
                            'adjustment_date'  => $adjustmentDate,
                            'remarks'          => '',
                        ];

                        // 每當累積到 batch_size 時插入數據並清空數組
                        if (count($records) >= $batch_size) {
                            DB::table('salary_adjustments')->insert($records);
                            $records = []; // 清空數據，釋放內存
                        }
                    }
                }
                // 重置已使用薪資類型列表，因為每個月可能會重複使用
                $usedSalaryTypes = new Collection();
            }
        }
        // 插入剩餘的記錄
        if (!empty($records)) {
            DB::table('salary_adjustments')->insert($records);
        }

        // 獲取所有新插入的 salary_adjustments 記錄
        $newRecords = DB::table('salary_adjustments')
            ->whereIn('employee_id', $employees->pluck('id')->toArray())
            ->whereBetween('adjustment_date', [Carbon::now()->subYear()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->get();

        // 對每個員工隨機選擇一到兩筆記錄來創建 audit_log
        $employeeRecords = $newRecords->groupBy('employee_id');

        foreach ($employeeRecords as $employeeId => $records) {
            $numberOfAuditLogs = rand(1, 2); // 隨機決定產生1到2筆 audit_log
            $randomRecords = $records->random($numberOfAuditLogs); // 隨機選擇記錄

            foreach ($randomRecords as $randomRecord) {
                DB::table('audit_logs')->insert([
                    'user_id'    => $randomRecord->employee_id,
                    'table_name' => 'salary_adjustments',
                    'record_id'  => $randomRecord->id,
                    'action'     => 'create',
                    'changes'    => json_encode([
                        'employee_id'      => $randomRecord->employee_id,
                        'salary_type_id'   => $randomRecord->salary_type_id,
                        'adjustment_type'  => $randomRecord->adjustment_type,
                        'adjustment_value' => $randomRecord->adjustment_value,
                        'adjustment_unit'  => $randomRecord->adjustment_unit,
                        'adjustment_date'  => $randomRecord->adjustment_date,
                        'remarks'          => $randomRecord->remarks,
                    ]),
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }
        }
    }
}
