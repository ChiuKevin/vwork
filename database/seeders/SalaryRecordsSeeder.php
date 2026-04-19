<?php

namespace Database\Seeders;

use App\Constants\EmployeeWorkDetail;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SalaryRecordsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = DB::table('companies')->get();
        $employees = DB::table('employees')->get();
        $currentMonth = Carbon::now();
        $counts = rand(5, 10);

        $batch_size = 1000; // 每次插入1000筆
        $records = [];

        foreach ($employees as $i => $employee) {
            $company = $companies[$i % count($companies)];

            for ($i = 1; $i <= $counts; $i++) {
                $payroll_date = $currentMonth->copy()->subMonths($counts - $i)->startOfMonth()->format('Y-m-d');

                $records[] = [
                    'payroll_date'    => $payroll_date,
                    'employee_id'     => $employee->id,
                    'company_id'      => $company->id,
                    'basic_salary'    => rand(30000, 50000),
                    'bonus'           => rand(0, 10000),
                    'total_allowance' => rand(0, 5000),
                    'net_salary'      => rand(30000, 65000),
                    'payment_method'  => array_rand(EmployeeWorkDetail::SALARY_PAYMENT_METHOD_TEXT),
                ];
            }
            // 每當累積到 batch_size 時插入數據並清空數組
            if (count($records) >= $batch_size) {
                DB::table('salary_records')->insert($records);
                $records = []; // 清空數據，釋放內存
            }
        }
        // 插入剩餘的記錄
        if (!empty($records)) {
            DB::table('salary_records')->insert($records);
        }
    }
}
