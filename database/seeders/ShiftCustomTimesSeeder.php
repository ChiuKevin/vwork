<?php

namespace Database\Seeders;

use App\Constants\ShiftRule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShiftCustomTimesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $records = DB::table('companies')
            ->join('shops', 'shops.company_id', '=', 'companies.id')
            ->join('employees', 'employees.company_id', '=', 'companies.id')
            ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
            ->join('employee_work_locations', 'employee_work_locations.employee_id', '=', 'employees.id')
            ->where([
                ['employee_work_details.shift_mode', ShiftRule::SHIFT_MODE_CUSTOM],
                ['employee_work_locations.shop_id', '=', DB::raw('shops.id')],
            ])
            ->select(
                'companies.id as company_id',
                'employees.id as employee_id',
                'shops.id as shop_id'
            )
            ->orderBy('employees.id')
            ->get()
            ->groupBy('company_id')
            ->map(function ($group) {
                return $group->take(50);
            });

        $now = now();

        $times = [];

        foreach ($records as $recordGroup) {
            foreach ($recordGroup as $record) {
                $dates = $this->generateRandomDatesForThreeMonths(10); // 每月10天

                foreach ($dates as $date) {
                    [$start_time, $end_time] = $this->generateRandomStartEndTime();

                    $times[] = [
                        'shop_id'     => $record->shop_id,
                        'employee_id' => $record->employee_id,
                        'date'        => $date,
                        'start_time'  => $start_time,
                        'end_time'    => $end_time,
                        'created_at'  => $now,
                        'updated_at'  => $now,
                    ];
                }
            }
        }

        DB::table('shift_custom_times')->insert($times);
    }

    /**
     * 生成隨機日期，包含當前月、前一月、下一月，每月10天。
     */
    private function generateRandomDatesForThreeMonths($daysPerMonth)
    {
        $dates = [];
        $months = [
            now()->subMonth(), // 前一月
            now(),             // 當前月
            now()->addMonth(), // 後一月
        ];

        foreach ($months as $month) {
            for ($i = 0; $i < $daysPerMonth; $i++) {
                $dates[] = $month->copy()->startOfMonth()->addDays(rand(0, $month->daysInMonth - 1))->toDateString();
            }
        }

        return $dates;
    }

    /**
     * 生成隨機開始和結束時間，允許跨日 (end_time < start_time)。
     */
    private function generateRandomStartEndTime()
    {
        $start_hour = rand(0, 23);
        $start_minute = rand(0, 59);
        $start_time = sprintf('%02d:%02d:00', $start_hour, $start_minute);

        // 時長隨機 1~12 小時
        $duration_hours = rand(1, 12);
        $end_hour = ($start_hour + $duration_hours) % 24;
        $end_minute = rand(0, 59);
        $end_time = sprintf('%02d:%02d:00', $end_hour, $end_minute);

        return [$start_time, $end_time];
    }
}
