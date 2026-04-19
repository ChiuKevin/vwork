<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExpenseRecordsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $expense_types = DB::table('expense_types')->get();
        $companies = DB::table('companies')->get();
        $employees = DB::table('employees')->get();
        $currentDate = Carbon::now();
        $counts = rand(5, 10);

        $batch_size = 1000; // 每次插入1000筆
        $records = [];

        foreach ($employees as $key => $employee) {
            $company = $companies[$key % count($companies)];
            $filtered_expense_types = $expense_types->where('company_id', $company->id);

            for ($i = 1; $i <= $counts; $i++) {
                $applicationDate = $currentDate->copy()->subDays(rand(0, 30))->format('Y-m-d');
                $paymentDate = $currentDate->copy()->addDays(rand(0, 30))->format('Y-m-d');

                $records[] = [
                    'type'               => $filtered_expense_types->random()->id,
                    'name'               => '我是報銷名稱',
                    'payment_date'       => $paymentDate,
                    'application_date'   => $applicationDate,
                    'expense_amount'     => rand(50, 1000),
                    'actual_amount_paid' => rand(50, 1000),
                    'reason'             => 'Some expense reason',
                    'employee_id'        => $employee->id,
                    'company_id'         => $company->id,
                ];
            }

            // 每當累積到 batch_size 時插入數據並清空數組
            if (count($records) >= $batch_size) {
                DB::table('expense_records')->insert($records);
                $records = []; // 清空數據，釋放內存
            }
        }
        // 處理最後剩餘的記錄
        if (!empty($records)) {
            DB::table('expense_records')->insert($records);
        }
    }
}
