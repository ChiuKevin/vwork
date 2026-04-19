<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PositionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = DB::table('companies')->get();
        $now = now();

        $positions_data = [
            ['name_zh' => '店長', 'name_en' => 'Store Manager'],
            ['name_zh' => '高級店務員', 'name_en' => 'Senior Store Clerk'],
            ['name_zh' => '店務員', 'name_en' => 'Store Clerk'],
            ['name_zh' => '見習店務員', 'name_en' => 'Trainee Store Clerk'],
            ['name_zh' => '倉務員', 'name_en' => 'Warehouse Clerk'],
            ['name_zh' => '經理', 'name_en' => 'Manager'],
            ['name_zh' => '助理', 'name_en' => 'Assistant'],
            ['name_zh' => '高級維修員', 'name_en' => 'Senior Technician'],
            ['name_zh' => '維修員', 'name_en' => 'Technician'],
            ['name_zh' => '見習維修員', 'name_en' => 'Trainee Technician'],
        ];

        $all_positions = [];

        foreach ($companies as $company) {
            foreach ($positions_data as $position_data) {
                $all_positions[] = [
                    'code'       => 'POS' . Str::random(5),
                    'name_zh'    => $position_data['name_zh'],
                    'name_en'    => $position_data['name_en'],
                    'company_id' => $company->id,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        DB::table('positions')->insert($all_positions);
    }
}
