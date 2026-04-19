<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AdminCompaniesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admins = DB::table('admins')->get();
        $companies = DB::table('companies')->get();

        $adminCompanies = [];

        foreach ($admins as $admin) {
            $randomCompanies = $companies->random(rand(1, $companies->count()));

            foreach ($randomCompanies as $company) {
                $adminCompanies[] = [
                    'admin_id'   => $admin->id,
                    'company_id' => $company->id,
                ];
            }
        }

        DB::table('admin_companies')->insert($adminCompanies);
    }
}
