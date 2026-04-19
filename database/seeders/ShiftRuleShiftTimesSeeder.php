<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShiftRuleShiftTimesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $shiftRules = DB::table('shift_rules')->get();
        $shiftTimes = DB::table('shift_times')->get();
        $now = now();

        $records = [];

        foreach ($shiftRules as $shiftRule) {
            foreach ($shiftTimes as $shiftTime) {
                if ($shiftRule->company_id != $shiftTime->company_id) continue;
                $records[] = [
                    'shift_rule_id' => $shiftRule->id,
                    'shift_time_id' => $shiftTime->id,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ];
            }
        }

        DB::table('shift_rule_shift_times')->insert($records);
    }
}
