<?php

namespace Database\Seeders;

use App\Constants\GainShareOption as GainShareOptionConstant;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GainShareOptionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = DB::table('companies')->get();
        $employees = DB::table('employees')->get();
        $batch_size = 1000; // 每次插入 1000 筆
        $records = [];

        $now = now();
        $tax_years = [Carbon::now()->year - 2, Carbon::now()->year - 1, Carbon::now()->year]; // 前年、去年、今年

        foreach ($employees as $i => $employee) {
            $company = $companies[$i % count($companies)];
            foreach ($tax_years as $year) {
                $records[] = [
                    'tax_year'    => $year,
                    'employee_id' => $employee->id,
                    'company_id'  => $company->id,
                    'amount'      => rand(2000, 29999),
                    'start_date'  => $now->copy()->subMonths(5),
                    'end_date'    => $now,
                    'status'      => GainShareOptionConstant::STATUS_ACTIVE,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ];

                // 每當累積到 batch_size 時插入數據並清空數組
                if (count($records) >= $batch_size) {
                    DB::table('gain_share_options')->insert($records);
                    $records = []; // 清空數據，釋放內存
                }
            }
        }

        // 處理最後剩餘的記錄
        if (!empty($records)) {
            DB::table('gain_share_options')->insert($records);
        }
    }
}
