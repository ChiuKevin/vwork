<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeShiftTimesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = DB::table('companies')
            ->join('employees', 'employees.company_id', '=', 'companies.id')
            ->select('companies.id as company_id', 'employees.id as employee_id')
            ->get();

        $shift_rule_times_by_company = DB::table('companies')
            ->join('shift_times', 'shift_times.company_id', '=', 'companies.id')
            ->select('companies.id as company_id', 'shift_times.id as shift_time_id')
            ->get()
            ->groupBy('company_id');

        $employee_shift_times = [];

        foreach ($employees as $employee) {
            $company_shift_rule_times = $shift_rule_times_by_company[$employee->company_id] ?? collect();

            if ($company_shift_rule_times->isEmpty()) continue;

            $randomShiftRuleTimes = $company_shift_rule_times->random(rand(1, $company_shift_rule_times->count()));

            foreach ($randomShiftRuleTimes as $shift_rule_time) {
                $employee_shift_times[] = [
                    'employee_id'   => $employee->employee_id,
                    'shift_time_id' => $shift_rule_time->shift_time_id,
                ];
            }
        }

        DB::table('employee_shift_times')->insert($employee_shift_times);
    }
}
