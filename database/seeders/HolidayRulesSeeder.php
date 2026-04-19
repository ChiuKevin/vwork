<?php

namespace Database\Seeders;

use App\Constants\HolidayRule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HolidayRulesSeeder extends Seeder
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
                $calculationMethod = array_rand(HolidayRule::CALCULATION_METHOD_TEXT);

                $rules[] = [
                    'name'                     => 'Holiday Rule ' . $i,
                    'status'                   => array_rand(HolidayRule::STATUS_TEXT),
                    'type'                     => array_rand(HolidayRule::TYPE_TEXT),
                    'self_applicable'          => array_rand(HolidayRule::SELF_APPLICABLE_TEXT),
                    'applicable_gender'        => array_rand(HolidayRule::APPLICABLE_GENDER_TEXT),
                    'calculation_method'       => $calculationMethod,
                    'min_days'                 => rand(1, 5),
                    'max_days'                 => rand(5, 15),
                    'eligibility_days'         => rand(30, 365),
                    'apply_before_days'        => rand(1, 30),
                    'include_non_working_days' => array_rand(HolidayRule::INCLUDE_NON_WORKING_DAYS_TEXT),
                    'carryover_days'           => rand(0, 10),
                    'allow_over_request'       => array_rand(HolidayRule::ALLOW_OVER_REQUEST_TEXT),
                    'company_id'               => $company->id,
                    'calculation_details'      => json_encode($this->generateCalculationDetails($calculationMethod)),
                ];
            }
        }

        DB::table('holiday_rules')->insert($rules);
    }

    private function generateCalculationDetails($method)
    {
        switch ($method) {
            case HolidayRule::CALCULATION_METHOD_SENIORITY: // 按年資調整假期
                return [
                    'years_of_service' => [
                        ['years' => 1, 'days' => rand(1, 10)],
                        ['years' => 5, 'days' => rand(10, 20)],
                    ],
                ];
            case HolidayRule::CALCULATION_METHOD_FIXED_ANNUAL: // 按年或月固定配額假期
                return [
                    'total_days' => rand(10, 20),
                    'frequency'  => rand(0, 1) ? 'monthly' : 'annual',
                ];
            case HolidayRule::CALCULATION_METHOD_ONE_TIME: // 一次性假期
                return [
                    'total_days' => rand(5, 15),
                ];
            case HolidayRule::CALCULATION_METHOD_UNLIMITED: // 無上限假期
                return [
                    'unlimited' => true,
                ];
            case HolidayRule::CALCULATION_METHOD_CONTINUOUS_SICK_LEAVE: // 連續性病假
                return [
                    'continuous_sick_leave' => true,
                ];
            default:
                return [];
        }
    }
}
