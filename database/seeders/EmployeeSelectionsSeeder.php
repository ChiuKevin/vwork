<?php

namespace Database\Seeders;

use App\Constants\EmployeeSelection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeSelectionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = DB::table('employees')->get();
        $now = now();

        $batch_size = 1000; // 每次插入1000筆
        $selections = [];

        foreach ($employees as $employee) {
            $languages = array_rand(EmployeeSelection::LANGUAGE_ARRAY, rand(1, 3));

            if (!is_array($languages)) {
                $languages = [$languages];
            }

            foreach ($languages as $language) {
                $remarks = null;
                if ($language === EmployeeSelection::LANGUAGE_OTHER) {
                    $remarks = 'Remarks for other language';
                }

                $selections[] = [
                    'employee_id'   => $employee->id,
                    'type'          => EmployeeSelection::TYPE_LANGUAGE,
                    'field_name'    => EmployeeSelection::TYPE_TEXT[EmployeeSelection::TYPE_LANGUAGE],
                    'field_content' => EmployeeSelection::LANGUAGE_ARRAY[$language],
                    'remarks'       => $remarks,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ];
            }
            // 每當累積到 batch_size 時插入數據並清空數組
            if (count($selections) >= $batch_size) {
                DB::table('employee_selections')->insert($selections);
                $selections = []; // 清空數據，釋放內存
            }
        }
        // 處理最後剩餘的記錄
        if (!empty($selections)) {
            DB::table('employee_selections')->insert($selections);
        }
    }
}
