<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DraftShiftSubmissionEmployeesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $submissions = DB::table('companies')
            ->join('shops', 'shops.company_id', '=', 'companies.id')
            ->join('draft_shift_submissions', 'draft_shift_submissions.shop_id', '=', 'shops.id')
            ->select(
                'companies.id as company_id',
                'shops.id as shop_id',
                'draft_shift_submissions.id as draft_shift_submissions_id',
                'draft_shift_submissions.year',
                'draft_shift_submissions.month'
            )
            ->get();

        $employees = DB::table('companies')
            ->join('employees', 'employees.company_id', '=', 'companies.id')
            ->join('employee_work_locations', 'employee_work_locations.employee_id', '=', 'employees.id')
            ->where('employee_work_locations.is_primary', 1)
            ->select(
                'companies.id as company_id',
                'employees.id as employee_id',
                'employee_work_locations.shop_id'
            )
            ->orderBy('companies.id')
            ->orderBy('employees.id')
            ->get()
            ->groupBy('company_id')
            ->map(function ($group) {
                return $group->take(50);
            })
            ->flatten(1);

        $records = [];

        foreach ($submissions as $submission) {
            foreach ($employees as $employee) {
                if ($submission->company_id != $employee->company_id || $submission->shop_id != $employee->shop_id) continue;

                $records[] = [
                    'draft_shift_submission_id' => $submission->draft_shift_submissions_id,
                    'employee_id'               => $employee->employee_id,
                    'apply_date'                => sprintf('%d-%02d-%02d', $submission->year, $submission->month, rand(15, 24)),
                    'shift_days'                => rand(10, 20),
                    'remarks'                   => '測試資料'
                ];
            }
        }

        DB::table('draft_shift_submission_employees')->insert($records);
    }
}
