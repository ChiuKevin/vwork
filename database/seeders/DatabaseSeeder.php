<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->clearPublicStorage();

        $this->increaseMemoryLimit();

        $this->call([
            CompaniesSeeder::class,
            PermissionsSeeder::class,
            AdminsSeeder::class,
            AdminCompaniesSeeder::class,
            UsersSeeder::class,
            RolesSeeder::class,
            EmployeesSeeder::class,
            EmployeeEmergencyContactsSeeder::class,
            EmployeeSelectionsSeeder::class,
            DepartmentsSeeder::class,
            BankInfosSeeder::class,
            PositionsSeeder::class,
            GradesSeeder::class,
            ShopsSeeder::class,
            CheckInPointsSeeder::class,
            PublicHolidaysSeeder::class,
            SalaryTypesSeeder::class,
            SalaryRulesSeeder::class,
            AttendanceRulesSeeder::class,
            HolidayRulesSeeder::class,
            LeaveRulesSeeder::class,
            EmployeeAllowancesSeeder::class,
            EmployeeWorkDetailsSeeder::class,
            EmployeeWorkLocationsSeeder::class,
            ShiftTimesSeeder::class,
            ShiftRulesSeeder::class,
            ShiftRuleShiftTimesSeeder::class,
            ShiftSettingsSeeder::class,
            ShiftsSeeder::class,
            ShiftEmployeesSeeder::class,
            ShiftCustomTimesSeeder::class,
            EmployeeShiftTimesSeeder::class,
            ShiftSwapsSeeder::class,
            ShiftAdditionsSeeder::class,
            ShiftDeletionsSeeder::class,
            ShiftChangesSeeder::class,
            DraftShiftsSeeder::class,
            DraftShiftSubmissionsSeeder::class,
            DraftShiftSubmissionEmployeesSeeder::class,
            AttendanceRecordsSeeder::class,
            LeaveRecordsSeeder::class,
            SalaryRecordsSeeder::class,
            SalaryAdjustmentsSeeder::class,
            ExpenseTypesSeeder::class,
            ExpenseRecordsSeeder::class,
            ApprovalsSeeder::class,
            EmployeeTaxInfosSeeder::class,
            EmployeeHongKongLeavesSeeder::class,
            TaxFormRecordsSeeder::class,
            DirectorFeesSeeder::class,
            GainShareOptionsSeeder::class,
        ]);

        $this->fixStorageOwnership();
    }

    private function clearPublicStorage(): void
    {
        $public_path = storage_path('app/public');

        $files = array_diff(scandir($public_path), ['.', '..', '.gitignore', 'placeholder']);

        foreach ($files as $file) {
            $filePath = $public_path . DIRECTORY_SEPARATOR . $file;
            if (is_dir($filePath)) {
                exec("rm -rf {$filePath}");
            } else {
                unlink($filePath);
            }
        }

        echo "Storage cleared using shell command.\n";
    }

    private function increaseMemoryLimit(): void
    {
        // 檢查並設置內存限制
        $current_limit = ini_get('memory_limit');
        if ($current_limit < '512M') { // 如果小於 512M，則設置更大的限制
            ini_set('memory_limit', '1G'); // 將內存限制提升至 1G
            echo "Memory limit increased from {$current_limit} to 1G\n";
        }
    }

    private function fixStorageOwnership(): void
    {
        $storage_path = storage_path();
        $owner = 'www-data';
        $group = 'www-data';

        shell_exec("chown -R {$owner}:{$group} {$storage_path}");
    }
}
