<?php

namespace Database\Seeders;

use App\Constants\Approval;
use App\Constants\ShiftRule;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class ShiftDeletionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $shifts = DB::table('companies')
            ->join('shops', 'shops.company_id', '=', 'companies.id')
            ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
            ->select(
                'companies.id as company_id',
                'shifts.id as shift_id',
                'shifts.start_time',
                'shifts.end_time'
            )
            ->get()
            ->groupBy('company_id')
            ->flatMap(function ($group) {
                return $group->random(min($group->count(), 30));
            });

        $employees = DB::table('companies')
            ->join('employees', 'employees.company_id', '=', 'companies.id')
            ->join('employee_shift_times', 'employee_shift_times.employee_id', '=', 'employees.id')
            ->join('shift_times', 'shift_times.id', '=', 'employee_shift_times.shift_time_id')
            ->select(
                'companies.id as company_id',
                'employees.id as employee_id',
                'employees.first_name_zh',
                'employees.last_name_zh',
                'shift_times.start_time',
                'shift_times.end_time'
            )
            ->orderBy('employees.id')
            ->take(50)
            ->get();

        $shift_deletions = [];

        foreach ($shifts as $shift) {
            foreach ($employees as $employee) {
                if (
                    $shift->company_id != $employee->company_id ||
                    $shift->start_time != $employee->start_time ||
                    $shift->end_time != $employee->end_time
                ) continue;

                $randomDate = Carbon::now()->subDays(rand(0, 30))->toDateString();

                $shift_deletions[] = [
                    'status'         => Arr::random(Approval::STATUS),
                    'type'           => Arr::random([ShiftRule::SHIFT_MODE_ROTATING, ShiftRule::SHIFT_MODE_CUSTOM]),
                    'employee_id'    => $employee->employee_id,
                    'shift_id'       => $shift->shift_id,
                    'apply_time'     => $randomDate,
                    'apply_remarks'  => "測試資料",
                ];
            }
        }

        if (!empty($shift_deletions)) {
            DB::table('shift_deletions')->insert($shift_deletions);
        }
    }
}
