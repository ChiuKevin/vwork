<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LeaveRulesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = DB::table('companies')->get();
        $holidayRuleIds = DB::table('holiday_rules')->pluck('id')->toArray();

        $rules = [];

        foreach ($companies as $company) {
            for ($i = 1; $i <= 5; $i++) {
                $selectedHolidayRuleIds = array_rand($holidayRuleIds, rand(1, min(5, count($holidayRuleIds))));

                $rules[] = [
                    'rule_name'        => 'Leave Rule ' . $i,
                    'holiday_rule_ids' => json_encode($selectedHolidayRuleIds),
                    'company_id'       => $company->id,
                ];
            }
        }

        DB::table('leave_rules')->insert($rules);
    }
}
