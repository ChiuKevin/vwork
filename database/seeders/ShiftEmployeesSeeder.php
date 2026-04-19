<?php

namespace Database\Seeders;

use App\Constants\ShiftRule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShiftEmployeesSeeder extends Seeder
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
                'shifts.suggested_people'
            )
            ->get();

        $employees = DB::table('companies')
            ->join('employees', 'employees.company_id', '=', 'companies.id')
            ->join('employee_work_details', 'employee_work_details.employee_id', '=', 'employees.id')
            ->where('employee_work_details.shift_mode', ShiftRule::SHIFT_MODE_ROTATING)
            ->select('employees.id as employee_id', 'employees.company_id')
            ->get()
            ->groupBy('company_id');

        $now = now();
        $shift_employees = [];

        foreach ($shifts as $shift) {
            $company_employees = $employees[$shift->company_id] ?? collect();

            if ($company_employees->isEmpty()) continue;

            $max_employees = $shift->suggested_people + rand(0, ceil($shift->suggested_people * 0.5));
            $random_employees = $company_employees->random(rand(1, $max_employees));

            foreach ($random_employees as $employee) {
                $shift_employees[] = [
                    'shift_id'    => $shift->shift_id,
                    'employee_id' => $employee->employee_id,
                    'created_at'  => $now,
                    'updated_at'  => $now,
                ];

                if (count($shift_employees) >= 1000) {
                    DB::table('shift_employees')->insert($shift_employees);
                    $shift_employees = [];
                }
            }
        }

        if (!empty($shift_employees)) {
            DB::table('shift_employees')->insert($shift_employees);
        }
    }
}
