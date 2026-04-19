<?php

namespace Database\Seeders;

use App\Constants\AttendanceRule;
use App\Constants\AttendanceRecord;
use App\Constants\General;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AttendanceRulesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = DB::table('companies')->get();

        $rules = [];

        foreach ($companies as $company) {
            for ($i = 1; $i <= 5; $i++) {
                $supportedModes = [array_rand(AttendanceRecord::CHECKIN_TYPE_TEXT)];

                $rules[] = [
                    'rule_code'                    => 'AR' . $i,
                    'status'                       => 1,
                    'rule_name'                    => 'Attendance Rule ' . $i,
                    'base_time'                    => array_rand(AttendanceRule::BASE_TIME_TEXT),
                    'supported_modes'              => json_encode($supportedModes),
                    'late_restriction'             => array_rand(General::YES_OR_NO_TEXT),
                    'late_grace_period'            => rand(5, 15),
                    'late_penalty'                 => array_rand(General::YES_OR_NO_TEXT),
                    'late_deduction_method'        => array_rand(AttendanceRule::LATE_DEDUCTION_METHOD_TEXT),
                    'early_leave_restriction'      => array_rand(General::YES_OR_NO_TEXT),
                    'early_leave_grace_period'     => rand(5, 15),
                    'early_leave_penalty'          => array_rand(General::YES_OR_NO_TEXT),
                    'early_leave_deduction_method' => array_rand(AttendanceRule::EARLY_LEAVE_DEDUCTION_METHOD_TEXT),
                    'overtime_minimum'             => rand(30, 60),
                    'absent_restriction'           => array_rand(General::YES_OR_NO_TEXT),
                    'absent_penalty'               => array_rand(General::YES_OR_NO_TEXT),
                    'absent_deduction_method'      => array_rand(AttendanceRule::ABSENT_DEDUCTION_METHOD_TEXT),
                    'remarks'                      => 'Remark ' . $i,
                    'company_id'                   => $company->id,
                ];
            }
        }

        DB::table('attendance_rules')->insert($rules);
    }
}
