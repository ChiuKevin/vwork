<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeWorkLocationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = Company::with(['employees', 'shops'])->get();

        $batch_size = 1000; // 每次插入1000筆
        $locations = [];

        foreach ($companies as $company) {
            foreach ($company->employees as $employee) {
                $shopIds = $company->shops->pluck('id');
                $primaryShopId = $shopIds->random();

                foreach ($shopIds as $shopId) {
                    $locations[] = [
                        'is_primary'  => ($shopId === $primaryShopId) ? 1 : 0,
                        'employee_id' => $employee->id,
                        'shop_id'     => $shopId,
                    ];
                }
            }
            // 每當累積到 batch_size 時插入數據並清空數組
            if (count($locations) >= $batch_size) {
                DB::table('employee_work_locations')->insert($locations);
                $locations = []; // 清空數據，釋放內存
            }
        }
        // 處理最後剩餘的記錄
        if (!empty($locations)) {
            DB::table('employee_work_locations')->insert($locations);
        }
    }
}
