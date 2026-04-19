<?php

namespace Database\Seeders;

use App\Constants\EmployeeEmergencyContact;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeEmergencyContactsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = DB::table('employees')->get();

        $batch_size = 1000; // 每次插入1000筆
        $contacts = [];

        foreach ($employees as $employee) {
            for ($i = 1; $i <= 2; $i++) {
                $contacts[] = [
                    'employee_id'        => $employee->id,
                    'name_zh'            => '緊急聯絡人' . $i,
                    'name_en'            => 'Emergency Contact ' . $i,
                    'relationship'       => array_rand(EmployeeEmergencyContact::RELATIONSHIP_TEXT),
                    'phone_country_code' => '+852',
                    'phone'              => '12345678',
                ];
            }
            // 每當累積到 batch_size 時插入數據並清空數組
            if (count($contacts) >= $batch_size) {
                DB::table('employee_emergency_contacts')->insert($contacts);
                $contacts = []; // 清空數據，釋放內存
            }
        }
        // 處理最後剩餘的記錄
        if (!empty($contacts)) {
            DB::table('employee_emergency_contacts')->insert($contacts);
        }
    }
}
