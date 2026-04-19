<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DraftShiftsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $shops = DB::table('companies')
            ->join('shops', 'shops.company_id', '=', 'companies.id')
            ->select('companies.id as company_id', 'shops.id as shop_id')
            ->get();

        $times = DB::table('companies')
            ->join('shift_rules', 'shift_rules.company_id', '=', 'companies.id')
            ->join('shift_rule_shift_times', 'shift_rule_shift_times.shift_rule_id', '=', 'shift_rules.id')
            ->join('shift_times', 'shift_times.id', '=', 'shift_rule_shift_times.shift_time_id')
            ->select(
                'companies.id as company_id',
                'shift_rules.id as shift_rule_id',
                'shift_rules.type',
                'shift_times.id as shift_time_id',
                'shift_times.name',
                'shift_times.start_time',
                'shift_times.end_time',
                'shift_times.suggested_people',
                'shift_times.bonus'
            )
            ->get();

        $now = now();
        $draft_shifts = [];
        $batchSize = 1000;

        $startOfNextMonth = Carbon::now()->addMonthNoOverflow()->startOfMonth();
        $daysInNextMonth = $startOfNextMonth->daysInMonth;

        foreach ($shops as $shop) {
            for ($day = 0; $day < $daysInNextMonth; $day++) {
                $currentDate = $startOfNextMonth->copy()->addDays($day)->format('Y-m-d');
                $type = Carbon::parse($currentDate)->isWeekday() ? 0 : 1;

                foreach ($times as $time) {
                    if ($time->company_id != $shop->company_id || $time->type != $type) continue;
                    $draft_shifts[] = [
                        'shop_id'          => $shop->shop_id,
                        'shift_rule_id'    => $time->shift_rule_id,
                        'shift_time_id'    => $time->shift_time_id,
                        'date'             => $currentDate,
                        'name'             => $time->name,
                        'start_time'       => $time->start_time,
                        'end_time'         => $time->end_time,
                        'suggested_people' => $time->suggested_people,
                        'bonus'            => $time->bonus,
                        'created_at'       => $now,
                        'updated_at'       => $now,
                    ];

                    if (count($draft_shifts) >= $batchSize) {
                        DB::table('draft_shifts')->insertOrIgnore($draft_shifts);
                        $draft_shifts = [];
                    }
                }
            }
        }

        if (!empty($draft_shifts)) {
            DB::table('draft_shifts')->insertOrIgnore($draft_shifts);
        }
    }
}
