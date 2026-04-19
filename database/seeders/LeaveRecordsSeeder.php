<?php

namespace Database\Seeders;

use App\Constants\LeaveRecord;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LeaveRecordsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = DB::table('companies')->get();
        $employees = DB::table('employees')->get();
        $rules = DB::table('holiday_rules')->get();

        $batch_size = 1000; // 每次插入1000筆
        $records = [];

        foreach ($employees as $i => $employee) {
            $company = $companies[$i % count($companies)];
            foreach (range(1, 5) as $index) {
                $applied_at = Carbon::now()->startOfMonth()->addDays(rand(0, Carbon::now()->daysInMonth - 1));
                $startHour = rand(9, 14);
                $startAt = (clone $applied_at)->addDays(rand(7, 14))->setTime($startHour, 0);
                $endAt = (clone $startAt)->setTime(18, 0);

                $records[] = [
                    'company_id'      => $company->id,
                    'employee_id'     => $employee->id,
                    'status'          => array_rand(LeaveRecord::STATUS_TEXT),
                    'type'            => array_rand(LeaveRecord::TYPE_TEXT),
                    'applied_at'      => $applied_at->toDateTimeString(),
                    'start_at'        => $startAt->toDateTimeString(),
                    'end_at'          => $endAt->toDateTimeString(),
                    'remarks'         => 'Remarks ' . $index,
                    'holiday_rule_id' => $rules->random()->id,
                ];
            }
            // 每當累積到 batch_size 時插入數據並清空數組
            if (count($records) >= $batch_size) {
                DB::table('leave_records')->insert($records);
                $records = []; // 清空數據，釋放內存
            }
        }
        // 處理最後剩餘的記錄
        if (!empty($records)) {
            DB::table('leave_records')->insert($records);
        }
    }
}
