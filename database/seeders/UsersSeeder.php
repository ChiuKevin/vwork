<?php

namespace Database\Seeders;

use App\Constants\Employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    const EMPLOYER_COUNTS = 9;
    const EMPLOYEE_COUNTS = 1500;

    public function run(): void
    {
        $companies = DB::table('companies')->get();
        $password = Hash::make('password');
        $now = now();

        foreach ($companies as $company) {
            $users[] = [
                'name'              => "Admin-{$company->name_zh}",
                'email'             => "admin-{$company->id}@example.com",
                'email_verified_at' => $now,
                'password'          => $password,
                'created_at'        => $now,
                'updated_at'        => $now,
            ];
        }

        foreach (Employee::TYPE as $type) {
            $counts = ($type == 0) ? $this::EMPLOYEE_COUNTS : $this::EMPLOYER_COUNTS;

            for ($i = 1; $i <= $counts; $i++) {
                $name = ($type == 0) ? 'Employee' : 'Employer';
                $email = ($type == 0) ? 'employee' : 'employer';

                $users[] = [
                    'name'              => "{$name}-{$i}",
                    'email'             => "{$email}-{$i}@example.com",
                    'email_verified_at' => $now,
                    'password'          => $password,
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ];
            }
        }

        DB::table('users')->insert($users);
    }
}
