<?php

namespace Database\Seeders;

use App\Constants\Employee;
use App\Constants\File;
use App\Constants\General;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EmployeesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = DB::table('users')->get();
        $companies = DB::table('companies')->get();
        $now = now();
        $employees = [];

        $primaryEmployerSet = [];

        foreach ($users as $i => $user) {
            $type = (str_contains($user->name, 'Employer')) ? 1 : 0;
            $typeName = ($type == 0) ? 'employee' : 'employer';
            $company = $companies[$i % count($companies)];
            $i += 1;

            $isPrimaryEmployer = 0; // 預設為 0
            if ($type == 1) { // 如果是 employer
                if (!isset($primaryEmployerSet[$company->id])) {
                    $isPrimaryEmployer = General::YES;
                    $primaryEmployerSet[$company->id] = true;
                }
            }

            $employee = [
                'user_id'             => $user->id,
                'company_id'          => $company->id,
                'status'              => Employee::STATUS_ACTIVE,
                'type'                => $type,
                'is_primary_employer' => $isPrimaryEmployer,
                'code'                => 'EMP' . Str::random(5),
                'nickname'            => 'Nickname ' . $i,
                'last_name_zh'        => '姓' . $i,
                'first_name_zh'       => '名' . $i,
                'last_name_en'        => 'Last ' . $i,
                'first_name_en'       => 'First ' . $i,
                'gender'              => array_rand(Employee::GENDER_TEXT),
                'salutation'          => array_rand(Employee::SALUTATION_TEXT),
                'birth_date'          => Carbon::now()->subYears(mt_rand(18, 60))->toDateString(),
                'birth_place'         => array_rand(Employee::BIRTH_PLACE_TEXT),
                'identity'            => array_rand(Employee::IDENTITY_TEXT),
                'identity_number'     => $this->generateHKID(),
                'address_zh'          => '地址' . $i,
                'address_en'          => 'Address ' . $i,
                'contact_address_zh'  => '聯絡地址' . $i,
                'contact_address_en'  => 'Contact Address ' . $i,
                'phone_country_code'  => '+852',
                'phone'               => '12345678',
                'personal_email'      => "{$typeName}-{$i}@gmail.com",
                'marital_status'      => array_rand(Employee::MARITAL_STATUS_TEXT),
                'remarks'             => 'remarks' . $i,
                'created_at'          => $now,
                'updated_at'          => $now,
            ];

            $employee['passport_issue_place'] = $employee['identity'] == Employee::IDENTITY_PASSPORT ? 'Shanghai' : '';

            $married = $employee['marital_status'] == Employee::MARITAL_STATUS_MARRIED;
            $employee['spouse_last_name_zh'] = $married ? '配偶姓' . $i : '';
            $employee['spouse_first_name_zh'] = $married ? '配偶名' . $i : '';
            $employee['spouse_last_name_en'] = $married ? 'SpouseLast ' . $i : '';
            $employee['spouse_first_name_en'] = $married ? 'SpouseFirst ' . $i : '';
            $employee['spouse_identity'] = $married ? array_rand(Employee::IDENTITY_TEXT) : Employee::IDENTITY_HK_IDENTITY;
            $employee['spouse_identity_number'] = $married ? $this->generateHKID() : '';
            $employee['spouse_passport_issue_place'] = $employee['spouse_identity'] == Employee::IDENTITY_PASSPORT ? 'Shanghai' : '';

            $employees[] = $employee;
        }

        DB::table('employees')->insert($employees);

        // 獲取 placeholder 圖片清單
        $placeholder_images = Storage::disk('public')->files('placeholder');

        $files = [];
        $employees = DB::table('employees')->get();

        // 隨機分配圖片給每個員工
        foreach ($employees as $employee) {
            $random_image_path = $placeholder_images[array_rand($placeholder_images)];
            $file_content = Storage::disk('public')->get($random_image_path);

            $files[] = $this->saveEmployeeFile($employee, $file_content);
        }

        DB::table('files')->insert($files);
    }

    private function saveEmployeeFile($employee, $fileContent): array
    {
        $filename = 'avatar_' . $employee->id . '_' . Str::random(10) . '.jpg';
        $fileableType = $employee->type == 1 ? File::FILEABLE_TYPE_EMPLOYER_PICS : File::FILEABLE_TYPE_EMPLOYEE_PICS;

        $filePath = File::FILEABLE_TYPE_PATH[$fileableType];
        Storage::disk('public')->put($filePath . $filename, $fileContent);

        return [
            'fileable_id'        => $employee->id,
            'fileable_type'      => $fileableType,
            'file_type'          => File::FILE_TYPE_JPG,
            'file_path'          => $filePath . $filename,
            'file_name'          => $filename,
            'original_file_name' => $filename,
        ];
    }

    private function generateHKID(): string
    {
        // 開頭 1-2 個隨機大寫字母
        $prefixLength = rand(1, 2);
        $prefix = '';
        for ($i = 0; $i < $prefixLength; $i++) {
            $prefix .= chr(rand(65, 90)); // A-Z 的 ASCII 碼
        }

        // 中間 6 個隨機數字
        $numbers = str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT);

        // 結尾 1 個隨機數字或大寫 A
        $suffix = rand(0, 10) < 10 ? rand(0, 9) : 'A';

        return $prefix . $numbers . $suffix;
    }
}
