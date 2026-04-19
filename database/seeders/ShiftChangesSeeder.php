<?php

namespace Database\Seeders;

use App\Constants\Approval;
use App\Constants\ShiftRule;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShiftChangesSeeder extends Seeder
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
                'shops.id as shop_id',
                'shifts.id as shift_id',
                'shifts.start_time',
                'shifts.end_time'
            )
            ->get();

        $shiftEmployees = DB::table('shift_employees')
            ->join('employees', 'employees.id', '=', 'shift_employees.employee_id')
            ->select(
                'shift_employees.shift_id',
                'employees.id as employee_id',
                'employees.company_id'
            )
            ->get()
            ->groupBy('shift_id');

        $groupedShifts = $shifts->groupBy(function ($shift) {
            return $shift->company_id . '-' . $shift->shop_id;
        });

        $shift_changes = [];

        foreach ($groupedShifts as $group) {
            $timeGroupedShifts = $group->groupBy(function ($shift) {
                return $shift->start_time . '-' . $shift->end_time;
            });

            foreach ($timeGroupedShifts as $shiftsWithSameTime) {
                if ($shiftsWithSameTime->count() < 2) {
                    continue;
                }

                $selectedShifts = $shiftsWithSameTime->random(2);
                $currentShift = $selectedShifts[0];
                $targetShift = $selectedShifts[1];

                $currentEmployees = $shiftEmployees->get($currentShift->shift_id) ?? collect();
                $targetEmployees = $shiftEmployees->get($targetShift->shift_id) ?? collect();

                if ($currentEmployees->isEmpty() || $targetEmployees->isEmpty()) {
                    continue;
                }

                $currentEmployee = $currentEmployees->random();
                $targetEmployee = $targetEmployees->random();

                $randomDate = Carbon::now()->subDays(rand(0, 30))->toDateString();
                $status = Approval::STATUS[array_rand(Approval::STATUS)];

                $shift_changes[] = [
                    'status'                => $status,
                    'type'                  => ShiftRule::SHIFT_MODE_ROTATING,
                    'shop_id'               => $currentShift->shop_id,
                    'current_shift_id'      => $currentShift->shift_id,
                    'current_employee_id'   => $currentEmployee->employee_id,
                    'target_shift_id'       => $targetShift->shift_id,
                    'target_employee_id'    => $targetEmployee->employee_id,
                    'apply_time'            => $randomDate,
                    'approved_at'           => $status == Approval::STATUS_APPROVED ? now() : null,
                    'approved_by'           => $status == Approval::STATUS_APPROVED ? 1 : null,
                    'approved_remarks'      => '調班假資料',
                    'created_at'            => Carbon::now(),
                    'updated_at'            => Carbon::now(),
                ];
            }
        }

        $shopEmployees = DB::table('shift_custom_times')
            ->select('shop_id', 'employee_id', 'id', 'date', 'start_time', 'end_time')
            ->get()
            ->groupBy('shop_id');

        foreach ($shopEmployees as $shopId => $employees) {
            $employeeShifts = $employees->groupBy('employee_id');

            foreach ($employeeShifts as $employeeId => $shifts) {
                if ($shifts->count() < 2) {
                    continue;
                }

                $currentShift = $shifts->random();
                $targetShift = $shifts->where('id', '!=', $currentShift->id)->random();
                $randomDate = Carbon::now()->subDays(rand(0, 30))->toDateString();
                $status = Approval::STATUS[array_rand(Approval::STATUS)];

                $shift_changes[] = [
                    'status'                => $status,
                    'type'                  => ShiftRule::SHIFT_MODE_CUSTOM,
                    'shop_id'               => $shopId,
                    'current_shift_id'      => $currentShift->id,
                    'current_employee_id'   => $employeeId,
                    'target_shift_id'       => $targetShift->id,
                    'target_employee_id'    => $employeeId,
                    'apply_time'            => $randomDate,
                    'approved_at'           => $status == Approval::STATUS_APPROVED ? now() : null,
                    'approved_by'           => $status == Approval::STATUS_APPROVED ? 1 : null,
                    'approved_remarks'      => '調班假資料',
                    'created_at'            => Carbon::now(),
                    'updated_at'            => Carbon::now(),
                ];
            }
        }

        DB::table('shift_changes')->insert($shift_changes);
    }
}
