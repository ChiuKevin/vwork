<?php

namespace Database\Seeders;

use App\Constants\File;
use App\Constants\General;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\Client\Pool;
use Carbon\Carbon;

class ShopsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = DB::table('companies')->get();
        $now = now();

        $shops = $files = [];

        foreach ($companies as $company) {
            for ($i = 1; $i <= 4; $i++) {
                $shops[] = [
                    'status'              => 1,
                    'code'                => 'SHOP' . Str::random(5),
                    'is_primary'          => array_rand(General::YES_OR_NO_TEXT),
                    'name_zh'             => '店鋪' . $i,
                    'name_en'             => 'Shop ' . $i,
                    'address_zh'          => '店鋪地址' . $i,
                    'address_en'          => 'shop address ' . $i,
                    'phone_country_code'  => '+86',
                    'phone'               => '123456' . $company->id . $i,
                    'email'               => 'shop' . $i . '@example.com',
                    'start_business_time' => sprintf('%02d:00:00', rand(7, 11)),
                    'end_business_time'   => sprintf('%02d:00:00', rand(17, 21)),
                    'company_id'          => $company->id,
                    'employee_id'         => $company->id,
                    'remarks'             => '備註信息' . $i,
                    'created_at'          => $now,
                    'updated_at'          => $now,
                ];
            }
        }

        DB::table('shops')->insert($shops);

        $shops = DB::table('shops')->get();

        Http::pool(function (Pool $pool) use ($shops, &$files): void {
            foreach ($shops as $shop) {
                $pool->as('shop_' . $shop->id)->get('https://picsum.photos/300/300?random=' . mt_rand())
                    ->then(function ($response) use ($shop, &$files): void {
                        if ($response->successful()) {
                            $filename = 'shop_' . $shop->id . '_' . Str::random(10) . '.jpg';
                            $filePath = File::FILEABLE_TYPE_PATH[File::FILEABLE_TYPE_STORE_PICS];
                            Storage::disk('public')->put($filePath . $filename, $response->body());

                            $files[] = [
                                'fileable_id'        => $shop->id,
                                'fileable_type'      => File::FILEABLE_TYPE_STORE_PICS,
                                'file_type'          => File::FILE_TYPE_JPG,
                                'file_path'          => $filePath . $filename,
                                'file_name'          => $filename,
                                'original_file_name' => $filename,
                            ];
                        }
                    });
            }
        });

        DB::table('files')->insert($files);
    }
}
