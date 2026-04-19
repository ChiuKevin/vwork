<?php

namespace Database\Seeders;

use App\Constants\SalaryType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeAllowancesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = DB::table('companies')->get();
        $employees = DB::table('employees')->get();
        $salaryTypes = DB::table('salary_types')->where([
            'category'           => SalaryType::CATEGORY_BASIC,
            'calculation_method' => SalaryType::CALCULATION_METHOD_WITH_LIMIT
        ])->get();

        $batch_size = 1000; // 每次插入1000筆
        $records = [];

        foreach ($employees as $i => $employee) {
            $company = $companies[$i % count($companies)];

            $filtered_salary_types = $salaryTypes->where('company_id', $company->id);

            for ($i = 1; $i <= 5; $i++) {
                $records[] = [
                    'amount'         => rand(1000, 5000),
                    'payment_cycle'  => rand(1, 2),
                    'salary_type_id' => $filtered_salary_types->random()->id,
                    'employee_id'    => $employee->id,
                    'company_id'     => $company->id,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ];
            }
            // 每當累積到 batch_size 時插入數據並清空數組
            if (count($records) >= $batch_size) {
                DB::table('employee_allowances')->insert($records);
                $records = []; // 清空數據，釋放內存
            }
        }
        // 處理最後剩餘的記錄
        if (!empty($records)) {
            DB::table('employee_allowances')->insert($records);
        }
    }
}
