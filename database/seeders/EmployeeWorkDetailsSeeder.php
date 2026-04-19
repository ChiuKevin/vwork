<?php

namespace Database\Seeders;

use App\Constants\EmployeeWorkDetail;
use App\Constants\ShiftRule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeWorkDetailsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = DB::table('employees')->get();
        $grades = DB::table('grades')->get();
        $positions = DB::table('positions')->get();
        $departments = DB::table('departments')->get();
        $salaryRules = DB::table('salary_rules')->get();
        $attendanceRules = DB::table('attendance_rules')->get();
        $leaveRules = DB::table('attendance_rules')->get();
        $now = now();
        $details = [];

        foreach ($employees as $employee) {
            // 篩選出與該員工 company_id 匹配的數據
            $filtered_grades = $grades->where('company_id', $employee->company_id);
            $filtered_positions = $positions->where('company_id', $employee->company_id);
            $filtered_departments = $departments->where('company_id', $employee->company_id);
            $filtered_supervisors = $employees->where('company_id', $employee->company_id);
            $filtered_salary_rules = $salaryRules->where('company_id', $employee->company_id);
            $filtered_attendance_rules = $attendanceRules->where('company_id', $employee->company_id);
            $filtered_leave_rules = $leaveRules->where('company_id', $employee->company_id);

            // 確保數據存在以防止空數據導致錯誤
            $grade_id = $filtered_grades->isNotEmpty() ? $filtered_grades->random()->id : null;
            $position_id = $filtered_positions->isNotEmpty() ? $filtered_positions->random()->id : null;
            $department_id = $filtered_departments->isNotEmpty() ? $filtered_departments->random()->id : null;
            $supervisor_id = $filtered_supervisors->isNotEmpty() ? $filtered_supervisors->random()->id : null;
            $salary_rule_id = $filtered_salary_rules->isNotEmpty() ? $filtered_salary_rules->random()->id : null;
            $attendance_rule_id = $filtered_attendance_rules->isNotEmpty() ? $filtered_attendance_rules->random()->id : null;
            $leave_rule_id = $filtered_leave_rules->isNotEmpty() ? $filtered_leave_rules->random()->id : null;

            $contract_mode = array_rand(EmployeeWorkDetail::CONTRACT_MODE_TEXT);
            $detail = [
                'employee_id'                => $employee->id,
                'grade_id'                   => $grade_id,
                'position_id'                => $position_id,
                'department_id'              => $department_id,
                'supervisor_id'              => $supervisor_id,
                'work_phone_country_code'    => $employee->phone_country_code,
                'work_phone'                 => $employee->phone,
                'work_email'                 => $employee->personal_email,
                'probation_period'           => 3,
                'unpaid_leave_start_date'    => null,
                'unpaid_leave_end_date'      => null,
                'notice_period'              => 1,
                'resignation_effective_date' => null,
                'resignation_reason'         => 1,
                'long_service_award'         => 0,
                'resignation_date'           => null,
                'resignation_payment_method' => 0,
                'contract_mode'              => $contract_mode,
                'employment_mode'            => array_rand(ShiftRule::EMPLOYMENT_MODE_TEXT),
                'shift_mode'                 => array_rand(ShiftRule::SHIFT_MODE_TEXT),
                'special_shift_salary'       => rand(0, 1),
                'is_paid'                    => array_rand(EmployeeWorkDetail::IS_PAID_TEXT),
                'mpf_contribution_ratio'     => rand(1, 100),
                'salary_type'                => array_rand(EmployeeWorkDetail::SALARY_TYPE_TEXT),
                'basic_salary'               => rand(30000, 50000),
                'salary_rule_id'             => $salary_rule_id,
                'salary_payment_method'      => 0,
                'attendance_rule_id'         => $attendance_rule_id,
                'attendance_available_modes' => json_encode((array)array_rand(EmployeeWorkDetail::CLOCKING_METHOD_TEXT, rand(1, min(2, count(EmployeeWorkDetail::CLOCKING_METHOD_TEXT))))),
                'work_from_home'             => array_rand(EmployeeWorkDetail::WORK_FROM_HOME_TEXT),
                'work_from_home_address'     => $employee->address_zh,
                'leave_rule_id'              => $leave_rule_id,
                'remarks'                    => '備註' . $employee->id,
            ];

            // 設置 employment_status 和相關字段，前9個員工在職方便測試
            if ($employee->id < 10) {
                $employment_status_rand = 1;
            } else
                $employment_status_rand = rand(0, 4);

            switch ($employment_status_rand) {
                case 0: // 已離職
                    $detail['employment_status'] = 0;
                    $detail['join_date'] = $now->copy()->subMonths(5);
                    $detail['resignation_effective_date'] = $now->copy()->subMonth();
                    $detail['resignation_reason'] = rand(1, 5);
                    $detail['resignation_date'] = $now->copy()->subMonth();
                    $detail['resignation_payment_method'] = array_rand(EmployeeWorkDetail::SALARY_PAYMENT_METHOD_TEXT);
                    break;
                case 1: // 正式員工
                    $detail['employment_status'] = 1;
                    $detail['join_date'] = $now->copy()->subMonths(4);
                    break;
                case 2: // 留職停薪
                    $detail['employment_status'] = 2;
                    $detail['join_date'] = $now;
                    $detail['unpaid_leave_start_date'] = $now->copy()->subMonth();
                    $detail['unpaid_leave_end_date'] = $now->copy()->addMonth();
                    break;
                case 3: // 試用期
                    $detail['employment_status'] = 1;
                    $detail['join_date'] = $now;
                    break;
                case 4: // 離職中
                    $detail['employment_status'] = 1;
                    $detail['join_date'] = $now;
                    $detail['resignation_effective_date'] = $now->copy()->addMonth();
                    $detail['resignation_reason'] = rand(1, 5);
                    $detail['resignation_payment_method'] = array_rand(EmployeeWorkDetail::SALARY_PAYMENT_METHOD_TEXT);
                    break;
            }

            $detail['probation_end_date'] = $detail['join_date']->copy()->addMonths($detail['probation_period']);
            $detail['contract_sign_date'] = $contract_mode !== 0 ? $detail['join_date'] : null;
            $detail['contract_term'] = 12;
            $detail['contract_expiry_date'] = $contract_mode !== 0 ? $detail['join_date']->copy()->addMonths(12) : null;

            $details[] = $detail;
        }

        DB::table('employee_work_details')->insert($details);
    }
}
