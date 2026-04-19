<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EmployeeHongKongLeavesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = DB::table('employees')->get();
        $batch_size = 1000; // 每次插入 1000 筆
        $records = [];

        $now = now();

        foreach ($employees as $employee) {
            // 隨機生成離港後的通訊地址
            $postDepartureAddress = '789 Departure Road, Overseas';

            // 隨機決定僱員的薪俸稅是否由僱主支付
            $employerPaysSalaryTax = rand(0, 1);

            // 隨機決定是否依據《稅務條款》第52(7)條規定扣超款額
            $deductionUnderTaxTerm = rand(0, 1);
            $estimatedAmount = $deductionUnderTaxTerm ? rand(1, 1000) : null;
            $nonDeductionReason = !$deductionUnderTaxTerm ? 'No deduction required due to policy' : null;

            // 隨機決定離開香港的原因（0~3）
            $leavingReason = rand(0, 3);
            $leavingReasonOtherRemarks = $leavingReason === 3 ? 'Personal circumstances' : null;

            // 隨機決定是否返回香港
            $willReturnToHk = rand(0, 1);
            $estimatedReturnDate = $willReturnToHk ? Carbon::now()->addDays(rand(1, 180))->toDateString() : null;

            // 隨機決定是否持有未行使的股份認購權
            $hasUnexercisedShareOptions = rand(0, 1);
            $unexercisedShareCount = $hasUnexercisedShareOptions ? rand(1, 1000) : null;
            $shareOptionGrantedDate = $hasUnexercisedShareOptions ? Carbon::now()->subDays(rand(1, 365))->toDateString() : null;

            $records[] = [
                'employee_id'                   => $employee->id,
                'leave_hk_date'                 => $now,
                'post_departure_address'        => $postDepartureAddress,
                'employer_pays_salary_tax'      => $employerPaysSalaryTax,
                'deduction_under_tax_term'      => $deductionUnderTaxTerm,
                'estimated_amount'              => $estimatedAmount,
                'non_deduction_reason'          => $nonDeductionReason,
                'leaving_reason'                => $leavingReason,
                'leaving_reason_other_remarks'  => $leavingReasonOtherRemarks,
                'will_return_to_hk'             => $willReturnToHk,
                'estimated_return_date'         => $estimatedReturnDate,
                'has_unexercised_share_options' => $hasUnexercisedShareOptions,
                'unexercised_share_count'       => $unexercisedShareCount,
                'share_option_granted_date'     => $shareOptionGrantedDate,
                'created_at'                    => $now,
                'updated_at'                    => $now,
            ];

            // 每當累積到 batch_size 時插入數據並清空數組
            if (count($records) >= $batch_size) {
                DB::table('employee_hong_kong_leaves')->insert($records);
                $records = []; // 清空數據，釋放內存
            }
        }

        // 處理最後剩餘的記錄
        if (!empty($records)) {
            DB::table('employee_hong_kong_leaves')->insert($records);
        }
    }
}
