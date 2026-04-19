<?php

namespace Database\Seeders;

use App\Constants\File;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;

class CompaniesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = [
            [
                'status'              => 1,
                'name_zh'             => '公司1',
                'name_en'             => 'Company 1',
                'address_zh'          => '公司地址1',
                'address_en'          => 'Company Address 1',
                'phone_country_code'  => '+852',
                'phone'               => '12345671',
                'fax_country_code'    => '+852',
                'fax'                 => '98765431',
                'email'               => 'contact@company1.com',
                'established_date'    => now()->toDateString(),
                'registered_location' => '中國香港',
                'tax_number'          => '6A112345678',
                'br_number'           => 'BR1234561',
                'ci_number'           => 'CI1234561',
                'remarks'             => 'company1'
            ],
            [
                'status'              => 1,
                'name_zh'             => '公司2',
                'name_en'             => 'Company 2',
                'address_zh'          => '公司地址2',
                'address_en'          => 'Company Address 2',
                'phone_country_code'  => '+852',
                'phone'               => '12345672',
                'fax_country_code'    => '+852',
                'fax'                 => '98765432',
                'email'               => 'contact@company2.com',
                'established_date'    => now()->toDateString(),
                'registered_location' => '中國香港',
                'tax_number'          => '6B112345678',
                'br_number'           => 'BR1234562',
                'ci_number'           => 'CI1234562',
                'remarks'             => 'company2'
            ],
            [
                'status'              => 1,
                'name_zh'             => '公司3',
                'name_en'             => 'Company 3',
                'address_zh'          => '公司地址3',
                'address_en'          => 'Company Address 3',
                'phone_country_code'  => '+852',
                'phone'               => '12345673',
                'fax_country_code'    => '+852',
                'fax'                 => '98765433',
                'email'               => 'contact@company3.com',
                'established_date'    => now()->toDateString(),
                'registered_location' => '中國香港',
                'tax_number'          => '6C112345678',
                'br_number'           => 'BR1234563',
                'ci_number'           => 'CI1234563',
                'remarks'             => 'company3'
            ]
        ];

        DB::table('companies')->insert($companies);

        $companies = DB::table('companies')->get();
        $files = [];

        Http::pool(function (Pool $pool) use ($companies, &$files): void {
            foreach ($companies as $company) {
                $this->addFileRequest($pool, $company, $files, 'logo', File::FILEABLE_TYPE_COMPANY_LOGO);
                $this->addFileRequest($pool, $company, $files, 'stamp', File::FILEABLE_TYPE_COMPANY_STAMP);
                $this->addFileRequest($pool, $company, $files, 'signature', File::FILEABLE_TYPE_COMPANY_SIGNATURE);
            }
        });

        DB::table('files')->insert($files);
    }

    private function addFileRequest(Pool $pool, object $company, array &$files, string $type, int $fileableType): void
    {
        $pool->as($type . '_' . $company->id)->get('https://picsum.photos/300/300?random=' . mt_rand())
            ->then(function (Response $response) use ($company, &$files, $type, $fileableType): void {
                if ($response->successful()) {
                    $filename = $type . '_' . Str::random(10) . '.jpg';
                    $path = File::FILEABLE_TYPE_PATH[$fileableType];
                    Storage::disk('public')->put($path . $filename, $response->body());

                    $files[] = [
                        'fileable_id'        => $company->id,
                        'fileable_type'      => $fileableType,
                        'file_type'          => File::FILE_TYPE_JPG,
                        'file_path'          => $path . $filename,
                        'file_name'          => $filename,
                        'original_file_name' => $filename,
                    ];
                }
            });
    }
}
