<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $groupedPermissions = [
            'company' => [
                'create_company_profile',
                'read_company_profile',
                'update_company_profile',
                'delete_company_profile',
                'create_department_and_positions',
                'read_department_and_positions',
                'update_department_and_positions',
                'delete_department_and_positions',
                'create_employee_management',
                'read_employee_management',
                'update_employee_management',
                'delete_employee_management',
                'approve_company_profile',
                'approve_department_and_positions',
                'approve_employee_management',
            ],
            'attendance' => [
                'create_employee_attendance_records',
                'read_employee_attendance_records',
                'update_employee_attendance_records',
                'delete_employee_attendance_records',
                'create_overtime_application',
                'read_overtime_application',
                'update_overtime_application',
                'delete_overtime_application',
                'create_clock_in_system_management',
                'read_clock_in_system_management',
                'update_clock_in_system_management',
                'delete_clock_in_system_management',
                'approve_employee_attendance_records',
                'approve_overtime_application',
                'approve_clock_in_system_management',
            ],
            'work' => [
                'create_shifts',
                'read_shifts',
                'update_shifts',
                'delete_shifts',
                'create_draft_shifts',
                'read_draft_shifts',
                'update_draft_shifts',
                'delete_draft_shifts',
                'create_shift_edits',
                'read_shift_edits',
                'update_shift_edits',
                'delete_shift_edits',
                'create_shift_swaps',
                'read_shift_swaps',
                'update_shift_swaps',
                'delete_shift_swaps',
                'approve_shifts',
                'approve_draft_shifts',
                'approve_shift_edits',
                'approve_shift_swaps',
            ],
            'leave' => [
                'create_leave_application',
                'read_leave_application',
                'update_leave_application',
                'delete_leave_application',
                'create_schedule_settings',
                'read_schedule_settings',
                'update_schedule_settings',
                'delete_schedule_settings',
                'approve_leave_application',
                'approve_schedule_settings',
            ],
            'finance' => [
                'create_payroll_management',
                'read_payroll_management',
                'update_payroll_management',
                'delete_payroll_management',
                'create_salary_adjustment',
                'read_salary_adjustment',
                'update_salary_adjustment',
                'delete_salary_adjustment',
                'create_reimbursement_application',
                'read_reimbursement_application',
                'update_reimbursement_application',
                'delete_reimbursement_application',
                'approve_payroll_management',
                'approve_salary_adjustment',
                'approve_reimbursement_application',
            ],
            'tax' => [
                'create_tax_forms',
                'read_tax_forms',
                'update_tax_forms',
                'delete_tax_forms',
                'create_employee_tax_status',
                'read_employee_tax_status',
                'update_employee_tax_status',
                'delete_employee_tax_status',
                'approve_tax_forms',
                'approve_employee_tax_status',
            ],
            'policy' => [
                'create_news_and_announcements',
                'read_news_and_announcements',
                'update_news_and_announcements',
                'delete_news_and_announcements',
                'create_employee_handbook',
                'read_employee_handbook',
                'update_employee_handbook',
                'delete_employee_handbook',
                'approve_news_and_announcements',
                'approve_employee_handbook',
            ],
        ];

        $permissions = [];
        foreach ($groupedPermissions as $category => $perms) {
            foreach ($perms as $perm) {
                $permissions[] = [
                    'name'       => $perm,
                    'category'   => $category,
                    'guard_name' => 'api'
                ];
            }
        }

        DB::table('permissions')->insert($permissions);
    }
}
