<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShiftTimesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = DB::table('companies')->get();
        $now = now();

        $times = [
            ['name' => '早班', 'start_time' => '06:00', 'end_time' => '12:00'],
            ['name' => '中班', 'start_time' => '12:00', 'end_time' => '18:00'],
            ['name' => '晚班', 'start_time' => '18:00', 'end_time' => '00:00'],
            ['name' => '夜班', 'start_time' => '00:00', 'end_time' => '06:00']
        ];

        $shift_times = [];

        foreach ($companies as $company) {
            foreach ($times as $time) {
                $bonus = ($time['name'] == '夜班') ? rand(0, 10000) / 100 : 0;
                $shift_times[] = [
                    'company_id'       => $company->id,
                    'name'             => $time['name'],
                    'start_time'       => $time['start_time'],
                    'end_time'         => $time['end_time'],
                    'suggested_people' => rand(3, 9),
                    'bonus'            => $bonus,
                    'created_at'       => $now,
                    'updated_at'       => $now,
                ];
            }
        }

        DB::table('shift_times')->insert($shift_times);
    }
}
