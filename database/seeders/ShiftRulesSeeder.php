<?php

namespace Database\Seeders;

use App\Constants\ShiftRule;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShiftRulesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = DB::table('companies')->get();
        $now = now();

        $items = [
            ['type' => ShiftRule::TYPE_WEEKDAY, 'employment_mode' => json_encode([0, 1, 2]), 'shift_mode' => json_encode([0, 1, 2])],
            ['type' => ShiftRule::TYPE_WEEKEND, 'employment_mode' => json_encode([0, 1, 2]), 'shift_mode' => json_encode([0, 1, 2])],
        ];

        $rules = [];

        foreach ($companies as $company) {
            foreach ($items as $item) {
                $rules[] = [
                    'company_id'           => $company->id,
                    'type'                 => $item['type'],
                    'employment_mode'      => $item['employment_mode'],
                    'shift_mode'           => $item['shift_mode'],
                    'public_holiday_bonus' => 50,
                    'created_at'           => $now,
                    'updated_at'           => $now,
                ];
            }
        }

        DB::table('shift_rules')->insert($rules);
    }
}
