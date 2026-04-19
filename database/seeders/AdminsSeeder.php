<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = now();

        $admins = [
            [
                'name' => 'Default Admin',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'admin_type' => 'super_admin',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        DB::table('admins')->insert($admins);

//        $admins = Admin::all();
//        $permissions = Permission::all()->pluck('name')->toArray();

//        foreach ($admins as $admin) {
//            if ($admin['admin_type'] == 'super_admin') {
//                $admin->syncPermissions($permissions);
//            }
//        }
    }
}
