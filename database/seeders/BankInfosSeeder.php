<?php

namespace Database\Seeders;

use App\Constants\BankInfo;
use App\Constants\Employee;
use App\Constants\File;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BankInfosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = DB::table('companies')->get();
        $banks = $companies->map(function ($company) {
            return [
                'type'           => BankInfo::TYPE_COMPANY,
                'bank_code'      => array_rand(BankInfo::BANK_CODE),
                'account_name'   => "Company {$company->id} Bank Account",
                'account_number' => '123456789',
                'related_id'     => $company->id,
                'remarks'        => "Remarks for company {$company->id} bank",
            ];
        })->toArray();

        foreach (Employee::TYPE as $type) {
            $typeName = $type == 0 ? 'employee' : 'employer';
            $userType = $type == 1 ? 1 : 2;
            $users = DB::table('users')->where('email', 'like', "%{$typeName}%")->get();
            $banks = array_merge($banks, $users->map(function ($user) use ($typeName, $userType) {
                return [
                    'type'           => $userType,
                    'bank_code'      => array_rand(BankInfo::BANK_CODE),
                    'account_name'   => "{$typeName} {$user->id} Bank Account",
                    'account_number' => '123456789',
                    'related_id'     => $user->id,
                    'remarks'        => "Remarks for {$typeName} bank",
                ];
            })->toArray());
        }

        DB::table('bank_infos')->insert($banks);

        // 獲取 placeholder 圖片清單
        $placeholder_images = Storage::disk('public')->files('placeholder');

        $files = [];
        $banks = DB::table('bank_infos')->get();

        // 隨機分配圖片給每個銀行資訊
        foreach ($banks as $bank) {
            $random_image_path = $placeholder_images[array_rand($placeholder_images)];
            $file_content = Storage::disk('public')->get($random_image_path);

            $files[] = $this->saveBankFile($bank, $file_content);
        }

        DB::table('files')->insert($files);
    }

    private function saveBankFile($bank, $fileContent): array
    {
        $typeName = Employee::TYPE_TEXT[$bank->type] ?? 'company';
        $filename = "{$typeName}_bank_" . Str::random(10) . '.jpg';
        $fileType = match ($bank->type) {
            1 => File::FILEABLE_TYPE_EMPLOYER_BANK_FILE,
            2 => File::FILEABLE_TYPE_EMPLOYEE_BANK_FILE,
            default => File::FILEABLE_TYPE_COMPANY_BANK_FILE,
        };

        $filePath = File::FILEABLE_TYPE_PATH[$fileType];
        Storage::disk('public')->put($filePath . $filename, $fileContent);

        return [
            'fileable_id'        => $bank->id,
            'fileable_type'      => $fileType,
            'file_type'          => File::FILE_TYPE_JPG,
            'file_path'          => $filePath . $filename,
            'file_name'          => $filename,
            'original_file_name' => $filename,
        ];
    }
}
