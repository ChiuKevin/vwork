<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SalaryRulesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = DB::table('companies')->get();
        $grades = DB::table('grades')->get();
        $salary_types = DB::table('salary_types')->get();

        $rules = [];

        $names = [
            'MANAGEMENT_TEAM'  => '管理層',
            'SALES_TEAM'       => '業務團隊',
            'GENERAL_EMPLOYEE' => '一般職員',
            'INTERN'           => '實習',
        ];

        foreach ($companies as $company) {
            $filtered_grades = $grades->where('company_id', $company->id);

            $statutory_salary_types = $salary_types->where('company_id', $company->id)->where('nature', 0);
            $custom_salary_types = $salary_types->where('company_id', $company->id)->where('nature', 1);

            foreach ($names as $code => $name) {
                $rules[] = [
                    'code'                   => $code,
                    'name'                   => $name,
                    'assign_by_grade'        => 0,
                    'grade_id'               => $filtered_grades->random()->id,
                    'statutory_salary_types' => json_encode($this->mapSalaryTypes($statutory_salary_types)),
                    'custom_salary_types'    => json_encode(
                        $code === 'INTERN'
                            ? $this->filterInternCustomSalary($custom_salary_types)
                            : $this->mapSalaryTypes($custom_salary_types, true)
                    ),
                    'remarks'                => '',
                    'company_id'             => $company->id,
                ];
            }
        }

        DB::table('salary_rules')->insert($rules);
    }

    /**
     * 將 SalaryType 分類為 basic, bonus, deduct
     */
    private function mapSalaryTypes($salary_types, $isRandom = false): array
    {
        $result = [
            'basic'  => [],
            'bonus'  => [],
            'deduct' => [],
        ];

        foreach ($salary_types as $type) {
            if ($isRandom && rand(0, 1) === 0) {
                continue;
            }

            if ($type->category == 0) {
                $result['basic'][] = $type->id;
            } elseif ($type->category == 1) {
                $result['bonus'][] = $type->id;
            } elseif ($type->category == 2) {
                $result['deduct'][] = $type->id;
            }
        }

        return $result;
    }

    /**
     * 針對實習類別，保留基本薪金和勤工獎
     */
    private function filterInternCustomSalary($custom_salary_types): array
    {
        $result = [
            'basic'  => [],
            'bonus'  => [],
            'deduct' => [],
        ];

        foreach ($custom_salary_types as $type) {
            if ($type->code == 'basic_salary') {
                $result['basic'][] = $type->id;
            }
            if ($type->code === 'attendance_bonus') {
                $result['bonus'][] = $type->id;
            }
        }

        return $result;
    }
}
