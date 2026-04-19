<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PublicHolidaysSeeder extends Seeder
{
    public function run()
    {
        DB::table('public_holidays')->insert([
            ['region' => 'hk', 'date' => '2024-01-01', 'name' => '元旦'],
            ['region' => 'hk', 'date' => '2024-02-10', 'name' => '春節'],
            ['region' => 'hk', 'date' => '2024-02-11', 'name' => '春節'],
            ['region' => 'hk', 'date' => '2024-02-12', 'name' => '春節'],
            ['region' => 'hk', 'date' => '2024-02-13', 'name' => '春節'],
            ['region' => 'hk', 'date' => '2024-03-29', 'name' => '耶穌受難節'],
            ['region' => 'hk', 'date' => '2024-03-30', 'name' => '耶穌受難節'],
            ['region' => 'hk', 'date' => '2024-04-01', 'name' => '復活節星期一'],
            ['region' => 'hk', 'date' => '2024-04-04', 'name' => '清明節'],
            ['region' => 'hk', 'date' => '2024-05-01', 'name' => '勞動節'],
            ['region' => 'hk', 'date' => '2024-05-15', 'name' => '佛誕'],
            ['region' => 'hk', 'date' => '2024-06-10', 'name' => '端午節'],
            ['region' => 'hk', 'date' => '2024-07-01', 'name' => '香港特別行政區成立紀念日'],
            ['region' => 'hk', 'date' => '2024-09-18', 'name' => '中秋節翌日'],
            ['region' => 'hk', 'date' => '2024-10-01', 'name' => '國慶日'],
            ['region' => 'hk', 'date' => '2024-10-11', 'name' => '重陽節'],
            ['region' => 'hk', 'date' => '2024-12-25', 'name' => '聖誕節'],
            ['region' => 'hk', 'date' => '2024-12-26', 'name' => '聖誕節後第一個平日'],
        ]);
    }
}
