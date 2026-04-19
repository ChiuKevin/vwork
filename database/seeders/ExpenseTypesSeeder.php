<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExpenseTypesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = DB::table('companies')->get();

        $types = [];

        $default_types = [
            [
                'code'    => 'transportation',
                'name'    => '交通費',
                'remarks' => '',
            ],
            [
                'code'    => 'business_trip',
                'name'    => '公幹',
                'remarks' => '',
            ],
            [
                'code'    => 'company_activity',
                'name'    => '公司活動',
                'remarks' => '',
            ],
            [
                'code'    => 'external_entertainment',
                'name'    => '對外應酬開支',
                'remarks' => '',
            ],
            [
                'code'    => 'maintenance',
                'name'    => '維修保養',
                'remarks' => '',
            ],
            [
                'code'    => 'new_or_replacement',
                'name'    => '添置/更換產品',
                'remarks' => '',
            ],
            [
                'code'    => 'other',
                'name'    => '其他',
                'remarks' => '',
            ]
        ];

        foreach ($companies as $company) {
            $current_default_types = array_map(function ($type) use ($company) {
                return array_merge($type, ['company_id' => $company->id]);
            }, $default_types);

            $types = array_merge($types, $current_default_types);
        }

        DB::table('expense_types')->insert($types);
    }
}
