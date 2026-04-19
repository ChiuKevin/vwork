<?php

namespace Database\Seeders;

use App\Constants\Approval;
use App\Constants\ShiftRule;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShiftSwapsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $shiftsByCompany = DB::table('companies')
            ->join('shops', 'shops.company_id', '=', 'companies.id')
            ->join('shifts', 'shifts.shop_id', '=', 'shops.id')
            ->select(
                'companies.id as company_id',
                'shops.id as shop_id',
                'shifts.id as shift_id',
                'shifts.start_time',
                'shifts.end_time'
            )
            ->get()
            ->groupBy('company_id');

        $employeesByCompany = DB::table('companies')
            ->join('employees', 'employees.company_id', '=', 'companies.id')
            ->join('employee_work_details', 'employee_work_details.id', '=', 'employees.id')
            ->where('employee_work_details.shift_mode', ShiftRule::SHIFT_MODE_ROTATING)
            ->select(
                'companies.id as company_id',
                'employees.id as employee_id'
            )
            ->orderBy('employees.id')
            ->get()
            ->groupBy('company_id')
            ->map(function ($employees) {
                return $employees->take(50);
            });

        $shift_swaps = $shift_swap_invitations = [];

        foreach ($shiftsByCompany as $companyId => $shifts) {
            $employees = $employeesByCompany[$companyId] ?? collect();
            if ($employees->isEmpty()) {
                continue;
            }

            $shiftsArray = $shifts->toArray();
            $employeesArray = $employees->toArray();

            foreach ($employeesArray as $employee) {
                for ($i = 0; $i < 15; $i++) {
                    $currentShift = $shiftsArray[array_rand($shiftsArray)];
                    $targetShift = $shiftsArray[array_rand($shiftsArray)];

                    $currentEmployee = $employee;
                    $targetEmployee = $employeesArray[array_rand($employeesArray)];

                    $status = array_rand([Approval::STATUS_TEXT]);

                    $applyDate = Carbon::now()->subDays(rand(1, 90));

                    $shiftSwapId = count($shift_swaps) + 1;

                    $shift_swaps[] = [
                        'status'                => $status,
                        'current_shift_id'      => $currentShift->shift_id,
                        'current_employee_id'   => $currentEmployee->employee_id,
                        'target_shift_id'       => $targetShift->shift_id,
                        'target_employee_id'    => $targetEmployee->employee_id,
                        'apply_time'            => $applyDate,
                        'approved_at'           => $status == Approval::STATUS_APPROVED ? now() : null,
                        'approved_by'           => $status == Approval::STATUS_APPROVED ? 1 : null,
                        'approved_remarks'      => '調班假資料',
                        'created_at'            => Carbon::now(),
                        'updated_at'            => Carbon::now(),
                    ];

                    $shift_swap_invitations[] = [
                        'status'        => 0,
                        'shift_swap_id' => $shiftSwapId,
                        'employee_id'   => $targetEmployee->employee_id,
                        'created_at'    => Carbon::now(),
                        'updated_at'    => Carbon::now(),
                    ];
                }
            }
        }

        DB::table('shift_swaps')->insert($shift_swaps);
        DB::table('shift_swap_invitations')->insert($shift_swap_invitations);
    }
}
