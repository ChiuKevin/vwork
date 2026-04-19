<?php

namespace Database\Seeders;

use App\Constants\Approval;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DraftShiftSubmissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = DB::table('companies')
            ->join('shops', 'shops.company_id', '=', 'companies.id')
            ->select(
                'companies.id as company_id',
                'shops.id as shop_id'
            )
            ->get();

        $submissions = [];
        $currentDate = Carbon::now();

        foreach ($items as $item) {
            for ($i = -1; $i <= 1; $i++) {
                $date = $currentDate->copy()->addMonths($i);
                $submissions[] = [
                    'shop_id' => $item->shop_id,
                    'status'  => array_rand([Approval::STATUS_PENDING, Approval::STATUS_APPROVED]),
                    'year'    => $date->year,
                    'month'   => $date->month
                ];
            }
        }

        DB::table('draft_shift_submissions')->insert($submissions);
    }
}
