<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShiftSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = DB::table('companies')->get();

        $now = now();
        $shift_settings = [];

        foreach ($companies as $company) {
            $shift_settings[] = [
                'company_id'         => $company->id,
                'handover_start_day' => 15,
                'handover_end_day'   => 24,
                'created_at'         => $now,
                'updated_at'         => $now
            ];
        }

        DB::table('shift_settings')->insert($shift_settings);
    }
}
