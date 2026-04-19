<?php

namespace Database\Seeders;

use App\Constants\CheckinPoint;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckInPointsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = DB::table('companies')->get();
        $shops = DB::table('shops')->get()->toArray();
        $now = now();

        $points = [];

        foreach ($companies as $company) {
            for ($i = 1; $i <= 5; $i++) {
                $points[] = [
                    'code'                   => 'CP' . Str::random(5),
                    'status'                 => array_rand(CheckinPoint::STATUS_TEXT),
                    'name'                   => 'Checkin Point ' . $i,
                    'type'                   => json_encode(array_rand(CheckinPoint::TYPE_TEXT, rand(1, 3))),
                    'default_checkin_method' => array_rand(CheckinPoint::TYPE_TEXT),
                    'checkin_periods'        => json_encode($this->generateCheckinPeriods($i)),
                    'remarks'                => 'remark' . $i,
                    'shop_id'                => $shops[array_rand($shops)]->id,
                    'company_id'             => $company->id,
                    'created_at'             => $now,
                    'updated_at'             => $now,
                ];
            }
        }

        DB::table('checkin_points')->insert($points);
    }

    private function generateCheckinPeriods(int $dayOffset): array
    {
        return [
            [
                'day'     => date('l', strtotime("Sunday +{$dayOffset} days")),
                'periods' => [
                    [
                        'start_time' => date('H:i:s', rand(0, 86400)),
                        'end_time'   => date('H:i:s', rand(0, 86400))
                    ]
                ]
            ]
        ];
    }
}
