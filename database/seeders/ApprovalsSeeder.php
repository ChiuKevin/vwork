<?php

namespace Database\Seeders;

use App\Constants\Approval;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ApprovalsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = DB::table('employees')->get()->groupBy('company_id');
        $shifts = DB::table('shifts')->get()->groupBy('employee_id');
        $attendances = DB::table('attendance_records')->get()->groupBy('employee_id');
        $leaves = DB::table('leave_records')->get()->groupBy('employee_id');
        $salaries = DB::table('salary_records')->get()->groupBy('employee_id');
        $expenses = DB::table('expense_records')->get()->groupBy('employee_id');
        $grades = DB::table('grades')->get()->groupBy('company_id');

        $recordTypes = [
            Approval::TYPE_SHIFT      => $shifts,
            Approval::TYPE_ATTENDANCE => $attendances,
            Approval::TYPE_LEAVE      => $leaves,
            Approval::TYPE_SALARY     => $salaries,
            Approval::TYPE_EXPENSE    => $expenses,
        ];

        $batch_size = 1000; // 每次插入1000筆
        $approvals = [];

        foreach ($employees as $company_id => $company_employees) {
            foreach ($company_employees as $employee) {
                $employee_grades = $grades->get($company_id, collect())->pluck('id');

                if ($employee_grades->isEmpty()) {
                    continue;
                }

                $levels = $this->generateLevels($employee_grades);

                foreach ($recordTypes as $type => $records) {
                    if ($records->has($employee->id)) {
                        foreach ($records[$employee->id] as $record) {
                            $approvals[] = $this->createApproval($type, $record->id, $levels, $company_employees);
                        }
                    }
                }
                // 每當累積到 batch_size 時插入數據並清空數組
                if (count($approvals) >= $batch_size) {
                    DB::table('approvals')->insert($approvals);
                    $approvals = []; // 清空數據，釋放內存
                }
            }
        }
        // 處理最後剩餘的記錄
        if (!empty($approvals)) {
            DB::table('approvals')->insert($approvals);
        }
    }

    private function generateLevels($employee_grades): array
    {
        $levels = [];
        for ($i = 0; $i < rand(1, 3); $i++) {
            $levels[] = [
                'grade_id'  => $employee_grades->random(),
                'status'    => array_rand(Approval::STATUS_TEXT),
                'timestamp' => null,
                'comments'  => '',
            ];
        }
        return $levels;
    }

    private function createApproval($type, $related_id, $levels, $company_employees): array
    {
        $now = now();

        if ($type === Approval::TYPE_EXPENSE) {
            $statusKeys = array_keys(Approval::STATUS_TEXT);
            $statusIndex = rand(0, 2);
            $status = $statusKeys[$statusIndex];
        } else {
            $status = array_rand(Approval::STATUS_TEXT);
        }

        // 隨機選取該公司的一個員工作為 approved_by
        $approved_by = $company_employees->random()->id;

        return [
            'type'        => $type,
            'related_id'  => $related_id,
            'status'      => $status,
            'levels'      => json_encode($levels),
            'comments'    => 'comments ' . $related_id,
            'approved_at' => $now,
            'approved_by' => $approved_by,
        ];
    }
}
