<?php

namespace Database\Seeders;

use App\Constants\TaxForm as TaxFormConstant;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaxFormRecordsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = DB::table('companies')->get();
        $employees = DB::table('employees')->get();
        $batch_size = 1000; // 每次插入 1000 筆
        $records = [];

        $now = now();
        $tax_years = [Carbon::now()->year - 2, Carbon::now()->year - 1, Carbon::now()->year]; // 前年、去年、今年

        foreach ($employees as $i => $employee) {
            $company = $companies[$i % count($companies)];
            foreach ($tax_years as $year) {
                $category = array_rand(TaxFormConstant::TAX_FORM_CATEGORY);

                $tax_form_category = TaxFormConstant::TAX_FORM_CATEGORY[$category];
                $form_format = array_rand(TaxFormConstant::FORM_FORMAT_MAP[$category]);
                $records[] = [
                    'employee_id'          => $employee->id,
                    'company_id'           => $company->id,
                    'tax_year'             => $year,
                    'tax_form_category'    => $tax_form_category,
                    'form_type'            => array_rand(TaxFormConstant::FORM_TYPE_MAP[$category]),
                    'form_format'          => $form_format,
                    'created_at'           => $now,
                    'updated_at'           => $now,
                ];

                // 每當累積到 batch_size 時插入數據並清空數組
                if (count($records) >= $batch_size) {
                    DB::table('tax_form_records')->insert($records);
                    $records = []; // 清空數據，釋放內存
                }
            }
        }

        // 處理最後剩餘的記錄
        if (!empty($records)) {
            DB::table('tax_form_records')->insert($records);
        }
    }
}
