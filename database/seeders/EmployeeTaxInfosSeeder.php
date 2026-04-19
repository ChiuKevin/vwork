<?php

namespace Database\Seeders;

use App\Constants\File;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EmployeeTaxInfosSeeder extends Seeder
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
            // 隨機決定是否提供居所
            $hasProvidedAccommodation = rand(0, 1); // 0 或 1 (false 或 true)
            $address = $hasProvidedAccommodation ? '123 Sample Street, Hong Kong' : null;
            $accommodationType = $hasProvidedAccommodation ? 'Apartment' : null;

            // 租金相關欄位
            $employerRentToLandlord = $hasProvidedAccommodation ? rand(1, 1000) : null;
            $employeeRentToLandlord = $hasProvidedAccommodation ? rand(1, 1000) : null;
            $employerReimburseEmployeeRent = $hasProvidedAccommodation ? rand(1, 1000) : null;
            $employeeRentToEmployer = $hasProvidedAccommodation ? rand(1, 1000) : null;

            // 隨機決定是否由非香港公司支付收入
            $incomePaidByNonHkCompany = rand(0, 1);
            $nonHkCompanyName = $incomePaidByNonHkCompany ? 'NonHK Corp ' . Str::random(5) : null;
            $nonHkCompanyAddress = $incomePaidByNonHkCompany ? '456 Foreign Road, NonHK' : null;
            $amountIfKnown = $incomePaidByNonHkCompany ? rand(1, 1000) : null;

            // 隨機決定是否在受僱前有股票認購權
            $shareOptionBeforeEmployment = rand(0, 1);

            $records[] = [
                'employee_id'                      => $employee->id,
                'has_provided_accommodation'       => $hasProvidedAccommodation,
                'address'                          => $address,
                'accommodation_type'               => $accommodationType,
                'employer_rent_to_landlord'        => $employerRentToLandlord,
                'employee_rent_to_landlord'        => $employeeRentToLandlord,
                'employer_reimburse_employee_rent' => $employerReimburseEmployeeRent,
                'employee_rent_to_employer'        => $employeeRentToEmployer,
                'income_paid_by_non_hk_company'    => $incomePaidByNonHkCompany,
                'non_hk_company_name'              => $nonHkCompanyName,
                'non_hk_company_address'           => $nonHkCompanyAddress,
                'amount_if_known'                  => $amountIfKnown,
                'share_option_before_employment'   => $shareOptionBeforeEmployment,
                'created_at'                       => $now,
                'updated_at'                       => $now,
            ];

            // 每當累積到 batch_size 時插入數據並清空數組
            if (count($records) >= $batch_size) {
                DB::table('employee_tax_infos')->insert($records);
                $records = []; // 清空數據，釋放內存
            }
        }

        // 處理最後剩餘的記錄
        if (!empty($records)) {
            DB::table('employee_tax_infos')->insert($records);
        }

        // 獲取 placeholder 圖片清單
        $placeholder_images = Storage::disk('public')->files('placeholder');

        $files = [];
        $employee_tax_infos = DB::table('employee_tax_infos')->get();

        // 隨機分配圖片
        foreach ($employee_tax_infos as $employee_tax_info) {
            $random_image_path = $placeholder_images[array_rand($placeholder_images)];
            $file_content = Storage::disk('public')->get($random_image_path);

            $files[] = $this->saveFile($employee_tax_info, $file_content);
        }

        DB::table('files')->insert($files);
    }

    private function saveFile($item, $fileContent): array
    {
        $filename = 'share_option_' . $item->id . '_' . Str::random(10) . '.jpg';
        $fileableType = File::FILEABLE_TYPE_EMPLOYEE_SHARE_OPTION_FILE;

        $filePath = File::FILEABLE_TYPE_PATH[$fileableType];
        Storage::disk('public')->put($filePath . $filename, $fileContent);

        return [
            'fileable_id'        => $item->id,
            'fileable_type'      => $fileableType,
            'file_type'          => File::FILE_TYPE_JPG,
            'file_path'          => $filePath . $filename,
            'file_name'          => $filename,
            'original_file_name' => $filename,
        ];
    }
}
