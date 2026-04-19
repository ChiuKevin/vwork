<?php

namespace Database\Seeders;

use App\Constants\Employee as EmployeeConstants;
use App\Constants\ShiftRule as ShiftRuleConstants;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GradesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = DB::table('companies')->get();
        $now = now();

        $grades = [
            ['code' => 'G1', 'name' => 'Grade A'],
            ['code' => 'G2', 'name' => 'Grade B'],
            ['code' => 'G3', 'name' => 'Grade C'],
            ['code' => 'G4', 'name' => 'Grade D'],
            ['code' => 'G5', 'name' => 'Grade E'],
        ];

        $all_positions = Position::all()->groupBy('company_id');
        $all_employees = Employee::where([
            'type'   => EmployeeConstants::TYPE_EMPLOYEE,
            'status' => EmployeeConstants::STATUS_ACTIVE,
        ])->get()->groupBy('company_id');

        $allGrades = [];

        foreach ($companies as $company) {
            foreach ($grades as $grade) {
                $targets = [
                    'positions' => $all_positions[$company->id]->random(mt_rand(1, 3))->pluck('id'),
                    'seniority' => rand(0, 2),
                    'employees' => $all_employees[$company->id]->random(mt_rand(0, 2))->pluck('id'),
                ];

                $allGrades[] = [
                    'code'            => $grade['code'],
                    'status'          => 1,
                    'name'            => $grade['name'],
                    'employment_mode' => array_rand(ShiftRuleConstants::EMPLOYMENT_MODE_TEXT),
                    'targets'         => json_encode($targets),
                    'remarks'         => $grade['name'] . ' remarks',
                    'company_id'      => $company->id,
                    'created_at'      => $now,
                    'updated_at'      => $now,
                ];
            }
        }

        DB::table('grades')->insert($allGrades);
    }
}
