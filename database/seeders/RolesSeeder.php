<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RolesSeeder extends Seeder
{
    public function run()
    {
        $companies = DB::table('companies')->get();
        $adminUsers = User::where('email', 'LIKE', 'admin-%@example.com')->get()->keyBy(function ($user) {
            preg_match('/admin-(\d+)@example.com/', $user->email, $matches);
            return $matches[1] ?? null;
        });

        $rolesToInsert = [];
        foreach ($companies as $company) {
            $roleNames = ['Admin', 'HR Manager', 'Finance Manager', 'Employee'];
            foreach ($roleNames as $roleName) {
                $rolesToInsert[] = [
                    'company_id' => $company->id,
                    'name'       => $roleName,
                    'guard_name' => 'api',
                    'code'       => Str::random(8),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        DB::table('roles')->insert($rolesToInsert);

        $roles = Role::whereIn('company_id', array_keys($adminUsers->toArray()))
            ->whereIn('name', ['Admin'])
            ->get()->keyBy(function ($role) {
                return "{$role->company_id}-{$role->name}";
            });

        foreach ($adminUsers as $companyId => $adminUser) {
            $roleKey = "{$companyId}-Admin";
            if (isset($roles[$roleKey])) {
                $adminUser->assignRole($roles[$roleKey]);
            }
        }
    }
}
