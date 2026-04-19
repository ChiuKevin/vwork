<?php

namespace Database\Seeders;

use App\Constants\AttendanceRecord;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AttendanceRecordsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = DB::table('companies')->get();
        $employees = DB::table('employees')->get();
        $shops = DB::table('shops')->get();
        $points = DB::table('checkin_points')->get();

        $batch_size = 1000; // 每次插入1000筆
        $records = [];

        foreach ($employees as $i => $employee) {
            $company = $companies[$i % count($companies)];
            $shopId = $shops->random()->id;
            $counts = rand(20, 28);

            for ($i = 1; $i <= $counts; $i++) {
                $records[] = [
                    'type'                  => array_rand(AttendanceRecord::TYPE_TEXT),
                    'checkin_type'          => array_rand(AttendanceRecord::CHECKIN_TYPE_TEXT),
                    'date'                  => date('Y-m') . '-' . str_pad($i, 2, '0', STR_PAD_LEFT),
                    'clock_in_time'         => date('H:i:s', mt_rand(0, time())),
                    'clock_out_time'        => date('H:i:s', mt_rand(0, time())),
                    'manual_checkin_reason' => array_rand(AttendanceRecord::MANUAL_CHECKIN_REASON_TEXT),
                    'reason_note'           => 'Some reason note',
                    'remarks'               => 'Some remarks',
                    'employee_id'           => $employee->id,
                    'checkin_point_id'      => $points->random()->id,
                    'shop_id'               => $shopId,
                    'company_id'            => $company->id,
                ];
            }

            // 每當累積到 batch_size 時插入數據並清空數組
            if (count($records) >= $batch_size) {
                DB::table('attendance_records')->insert($records);
                $records = []; // 清空數據，釋放內存
            }
        }
        // 處理最後剩餘的記錄
        if (!empty($records)) {
            DB::table('attendance_records')->insert($records);
        }
    }
}
