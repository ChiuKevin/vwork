<?php

return [
    'approval'                   => [
        'type'   => [
            'shift'      => 'Shift',
            'salary'     => 'Salary',
            'leave'      => 'Leave',
            'attendance' => 'Attendance',
            'expense'    => 'Expense',
        ],
        'status' => [
            'pending'        => 'Pending',
            'approved'       => 'Approved',
            'rejected'       => 'Rejected',
            'closed'         => 'Closed',
            'awaiting_reply' => 'Awaiting Reply'
        ],
    ],
    'auth'                       => [
        'email_required'    => 'The email field is required.',
        'email_invalid'     => 'Please enter a valid email address.',
        'password_required' => 'The password field is required.',
        'password_min'      => 'The password must be at least 8 characters long.',
    ],
    'employee'                   => [
        'status'         => [
            'active'    => 'Active',
            'inactive'  => 'Inactive',
            'pending'   => 'Pending',
            'probation' => 'Probation',
            'resigning' => 'Resigning',
        ],
        'type'           => [
            'employee' => 'Employee',
            'employer' => 'Employer',
        ],
        'gender'         => [
            'male'   => 'Male',
            'female' => 'Female',
        ],
        'birth_place'    => [
            'hongkong' => 'Hong Kong',
            'china'    => 'China',
            'taiwan'   => 'Taiwan',
            'other'    => 'Other'
        ],
        'identity'       => [
            'hk_identity' => 'Hong Kong Identity Card',
            'passport'    => 'Passport',
        ],
        'marital_status' => [
            'single'   => 'Single',
            'married'  => 'Married',
            'divorced' => 'Divorced',
            'widowed'  => 'Widowed',
        ],
        'salutation'     => [
            'mr'   => 'Mr.',
            'mrs'  => 'Mrs.',
            'ms'   => 'Ms.',
            'miss' => 'Miss.',
        ],
    ],
    'employee_selections'        => [
        'language' => [
            'cantonese' => 'Cantonese',
            'english'   => 'English',
            'mandarin'  => 'Mandarin',
            'other'     => 'Other'
        ]
    ],
    'employee_emergency_contact' => [
        'relationship' => [
            'spouse'   => 'Spouse',
            'parent'   => 'Parent',
            'child'    => 'Child',
            'sibling'  => 'Sibling',
            'relative' => 'Relative',
            'friend'   => 'Friend',
            'other'    => 'Other',
        ]
    ],
    'bank_info'                  => [
        'type'      => [
            'company'  => 'Company',
            'employer' => 'Employer',
            'employee' => 'Employee',
        ],
        'bank_code' => [
            'HNCB' => 'Hua Nan Commercial Bank',
            'HSBC' => 'HSBC Bank',
            'CITI' => 'Citibank',
            'TBBK' => 'Taipei Fubon Bank',
            'ESUN' => 'Esun Bank',
            'TCB'  => 'Taiwan Cooperative Bank',
        ],
    ],
    'employee_work_detail'       => [
        'employment_status'          => [
            'active'   => 'Active',
            'inactive' => 'Inactive',
            'pending'  => 'Pending',
        ],
        'probation_period'           => [
            '1_month'  => '1 month',
            '2_months' => '2 months',
            '3_months' => '3 months',
            '4_months' => '4 months',
            '5_months' => '5 months',
            '6_months' => '6 months',
        ],
        'notice_period'              => [
            '1_month'  => '1 month',
            '2_months' => '2 months',
            '3_months' => '3 months',
            '4_months' => '4 months',
            '5_months' => '5 months',
            '6_months' => '6 months',
        ],
        'resignation_reason'         => [
            'resign'          => 'Resign',
            'retire'          => 'Retire',
            'dismissal'       => 'Dismissal',
            'die'             => 'Die',
            'leave_hong_kong' => 'Leave Hong Kong',
        ],
        'long_service_award'         => [
            'no'  => 'No',
            'yes' => 'Yes',
        ],
        'resignation_payment_method' => [
            'bank_transfer' => 'Bank transfer',
            'cheque'        => 'Cheque',
        ],
        'contract_mode'              => [
            'permanent' => 'Permanent',
            'temporary' => 'Temporary',
            'contract'  => 'Contract',
        ],
        'contract_term'              => [
            '1_month'   => '1 month',
            '2_months'  => '2 months',
            '3_months'  => '3 months',
            '4_months'  => '4 months',
            '5_months'  => '5 months',
            '6_months'  => '6 months',
            '7_months'  => '7 months',
            '8_months'  => '8 months',
            '9_months'  => '9 months',
            '10_months' => '10 months',
            '11_months' => '11 months',
            '1_year'    => '1 year',
            '2_years'   => '2 years',
        ],
        'special_shift_salary'       => [
            'no'  => 'No',
            'yes' => 'Yes',
        ],
        'is_paid'                    => [
            'no'  => 'No',
            'yes' => 'Yes',
        ],
        'salary_payment_method'      => [
            'bank_transfer' => 'Bank transfer',
            'cheque'        => 'Cheque',
            'cash'          => 'Cash',
        ],
        'work_from_home'             => [
            'no'  => 'No',
            'yes' => 'Yes',
        ],
        'salary_type'                => [
            'monthly' => 'Monthly',
            'hourly'  => 'Hourly',
        ],
        'is_primary'                 => [
            'no'  => 'No',
            'yes' => 'Yes',
        ],
    ],
    'attendance_available_mode'  => [
        'app'           => 'APP',
        'physical_card' => 'Physical card'
    ],
    'employee_work_location'     => [
        'is_primary' => [
            'no'  => 'No',
            'yes' => 'Yes',
        ],
    ],
    'leave'                      => [
        'status' => [
            'pending'   => 'Pending',
            'approved'  => 'Approved',
            'rejected'  => 'Rejected',
            'cancelled' => 'Cancelled',
        ],
        'type'   => [
            'annual'     => 'Annual',
            'sick'       => 'Sick',
            'maternity'  => 'Maternity',
            'paternity'  => 'Paternity',
            'compassion' => 'Compassion',
            'unpaid'     => 'Unpaid',
            'other'      => 'Other',
        ],
    ],
    'attendance_record'          => [
        'type'                  => [
            'overtime' => 'Overtime',
            'make_up'  => 'Make up',
        ],
        'checkin_type'          => [
            'bluetooth' => 'Bluetooth',
            'qrcode'    => 'QR code',
            'gps'       => 'GPS',
            'manual'    => 'Manual',
        ],
        'manual_checkin_reason' => [
            'device_issue'   => 'Device issue',
            'weak_signal'    => 'Weak signal',
            'forgot_checkin' => 'Forgot checkin',
            'without_mobile' => 'Without mobile',
            'traffic'        => 'Traffic',
            'body_weak'      => 'Body weak',
            'unexpected'     => 'Unexpected',
            'others'         => 'Others',
        ],
        'manual_clock_type'     => [
            'clock_in'  => 'Clock in',
            'clock_out' => 'Clock out',
        ],
        'filter_status'         => [
            'on_time'     => 'On time',
            'later'       => 'Later',
            'leave_early' => 'Leave early',
            'overtime'    => 'Overtime',
            'make_up'     => 'Make up',
            'absenteeism' => 'Absenteeism'
        ],
    ],
    'attendance_rule'            => [
        'base_time'                    => [
            'contract' => 'Contract',
            'work'     => 'Work',
        ],
        'late_deduction_method'        => [
            'minutes' => 'Minutes',
            'day'     => 'Day',
        ],
        'early_leave_deduction_method' => [
            'minutes' => 'Calculated by salary proportion per minute',
            'day'     => 'Deduct one day’s salary for the day',
        ],
        'absent_deduction_method'      => [
            'minutes' => 'Calculated by salary proportion per minute',
            'day'     => 'Deduct one day’s salary for the day',
        ],
    ],
    'checkin_point'              => [
        'type'   => [
            'bluetooth' => 'Bluetooth',
            'qrcode'    => 'QR code',
            'gps'       => 'GPS',
        ],
        'status' => [
            'disabled' => 'Disabled',
            'enabled'  => 'Enabled',
        ],
    ],
    'file'                       => [
        'file_type'     => [
            'jpg'  => 'JPG Image',
            'png'  => 'PNG Image',
            'pdf'  => 'PDF File',
            'doc'  => 'Word File',
            'docx' => 'Word File',
            'xls'  => 'Excel File',
            'xlsx' => 'Excel File',
            'ppt'  => 'PowerPoint File',
            'pptx' => 'PowerPoint File',
            'txt'  => 'Text File',
        ],
        'fileable_type' => [
            'employer_pics'              => 'Employer Pics',
            'employer_identity_file'     => 'Employer Identity File',
            'employer_file'              => 'Employer File',
            'employer_bank_file'         => 'Employer Bank File',
            'employee_pics'              => 'Employee Pics',
            'employee_identity_file'     => 'Employee Identity File',
            'employee_file'              => 'Employee File',
            'employee_bank_file'         => 'Employee Bank File',
            'company_bank_file'          => 'Company Bank File',
            'store_pics'                 => 'Store Pics',
            'company_logo'               => 'Company Logo',
            'company_stamp'              => 'Company Stamp',
            'company_signature'          => 'Company Signature',
            'attendance_file'            => 'Manual attendance file',
            'employer_passport_file'     => 'Employer Passport File',
            'employee_passport_file'     => 'Employee Passport File',
            'employer_leave_file'        => 'Employer leave file',
            'employee_leave_file'        => 'Employee leave file',
            'expense_receipt_file'       => 'Expense Receipt File',
            'employee_share_option_file' => 'Employee Share Option File',
        ],
    ],
    'general'                    => [
        'no'       => 'No',
        'yes'      => 'Yes',
        'status'   => [
            'inactive' => 'Inactive',
            'active'   => 'Active',
            'pending'  => 'Pending',
        ],
        'disabled' => 'Disabled',
        'enabled'  => 'Enabled',
        'month'    => [
            'january'   => 'January',
            'february'  => 'February',
            'march'     => 'March',
            'april'     => 'April',
            'may'       => 'May',
            'june'      => 'June',
            'july'      => 'July',
            'august'    => 'August',
            'september' => 'September',
            'october'   => 'October',
            'november'  => 'November',
            'december'  => 'December',
        ],
    ],
    'leave_record'               => [
        'type' => [
            'paid'   => 'Paid',
            'unpaid' => 'Unpaid',
        ],
    ],
    'salary_type'                => [
        'category'                     => [
            'basic'  => 'Basic',
            'bonus'  => 'Bonus',
            'deduct' => 'Deduct',
        ],
        'nature'                       => [
            'statutory' => 'Statutory',
            'custom'    => 'Custom',
        ],
        'calculation_method'           => [
            'individual'                => 'Individual',
            'fixed_amount'              => 'Fixed amount',
            'with_limit'                => 'With limit',
            'salary_basis_x'            => 'Salary basis ×',
            'income_related'            => 'Proportional to employee income',
            'notice_period_average'     => 'Average monthly salary of the last 12 months × notice period months',
            'final_month_service_years' => '(Full monthly salary of the final month × 2/3) × years of service',
            'late_deduction'            => 'Basic salary ÷ (daily working hours × 60 minutes × days in month) × minutes of tardiness in the month',
            'overtime'                  => 'Basic salary ÷ days in month ÷ daily working hours × approved overtime hours in the month',
        ],
        'calculation_unit'             => [
            'day'              => 'Day',
            'month'            => 'Month',
            'year'             => 'Year',
            'per_time'         => 'Per time',
            'upon_achievement' => 'Upon achievement',
        ],
        'payment_cycle'                => [
            'none'        => 'None',
            'monthly'     => 'Monthly',
            'yearly'      => 'Yearly',
            'termination' => 'Termination',
        ],
        'qualification_effective_time' => [
            'none'               => 'None',
            'after_joining'      => 'After joining',
            'after_probation'    => 'After probation',
            'at_termination'     => 'At termination',
            'after_working_full' => 'After working full',
        ],
        'qualification_effective_unit' => [
            'day'   => 'Day',
            'month' => 'Month',
            'year'  => 'Year',
        ],
        'additional_qualification'     => [
            'none'                     => 'None',
            'agreement_required'       => 'Agreement required',
            'attendance_performance'   => 'Attendance performance',
            'work_performance'         => 'Work performance',
            'work_duration_5_years_up' => 'Starting from working for 5 years and meeting the following conditions:',
        ],
    ],
    'shift'                      => [
        'status' => [
            'scheduled' => 'Scheduled',
            'cancelled' => 'Cancelled',
            'updated'   => 'Updated',
        ],
    ],
    'shift_rule'                 => [
        'status'          => [
            'disabled' => 'Disabled',
            'enabled'  => 'Enabled',
        ],
        'type'            => [
            'weekday'        => 'Weekday',
            'weekend'        => 'Weekend',
            'holiday'        => 'Holiday',
            'public_holiday' => 'Public holiday',
        ],
        'employment_mode' => [
            'full_time'  => 'Full-time',
            'part_time'  => 'Part-time',
            'freelancer' => 'Freelancer',
        ],
        'shift_mode'      => [
            'fixed'    => 'Fixed',
            'rotating' => 'Rotating',
            'custom'   => 'Custom'
        ],
    ],
    'holiday_rule'               => [
        'type'               => [
            'paid'   => 'Paid',
            'unpaid' => 'Unpaid',
        ],
        'self_applicable'    => [
            'uncertain' => 'Uncertain',
        ],
        'applicable'         => [
            'gender' => [
                'all'    => 'All',
                'male'   => 'Male',
                'female' => 'Female',
            ],
        ],
        'calculation_method' => [
            'seniority'             => 'Seniority',
            'fixed_annual'          => 'Fixed annual',
            'one_time'              => 'One time',
            'unlimited'             => 'Unlimited',
            'continuous_sick_leave' => 'Continuous sick leave',
        ],
    ],
    'permission'                 => [
        'company_management' => [
            'view_company_profile'             => 'Can view company profile',
            'view_department_and_positions'    => 'Can view departments and positions',
            'view_employee_management'         => 'Can view employee management',
            'view_permission_management'       => 'Can view permission management',
            'edit_company_profile'             => 'Can edit company profile',
            'edit_department_and_positions'    => 'Can edit departments and positions',
            'edit_employee_management'         => 'Can edit employee management',
            'edit_permission_management'       => 'Can edit permission management',
            'approve_company_profile'          => 'Can approve company profile',
            'approve_department_and_positions' => 'Can approve departments and positions',
            'approve_employee_management'      => 'Can approve employee management',
            'approve_permission_management'    => 'Can approve permission management',
        ],

        'attendance_management' => [
            'view_employee_attendance_records'    => 'Can view employee attendance records',
            'view_overtime_application'           => 'Can view overtime application',
            'view_clock_in_system_management'     => 'Can view clock-in system management',
            'edit_employee_attendance_records'    => 'Can edit employee attendance records',
            'edit_overtime_application'           => 'Can edit overtime application',
            'edit_clock_in_system_management'     => 'Can edit clock-in system management',
            'approve_employee_attendance_records' => 'Can approve employee attendance records',
            'approve_overtime_application'        => 'Can approve overtime application',
            'approve_clock_in_system_management'  => 'Can approve clock-in system management',
        ],

        'work_management' => [
            'view_work_schedule'               => 'Can view work schedule',
            'view_next_month_schedule'         => 'Can view next month’s schedule',
            'view_shift_change_application'    => 'Can view shift change application',
            'view_shift_setting'               => 'Can view shift setting',
            'edit_work_schedule'               => 'Can edit work schedule',
            'edit_next_month_schedule'         => 'Can edit next month’s schedule',
            'edit_shift_change_application'    => 'Can edit shift change application',
            'edit_shift_setting'               => 'Can edit shift setting',
            'approve_work_schedule'            => 'Can approve work schedule',
            'approve_next_month_schedule'      => 'Can approve next month’s schedule',
            'approve_shift_change_application' => 'Can approve shift change application',
            'approve_shift_setting'            => 'Can approve shift setting',
        ],

        'leave_management' => [
            'view_leave_application'    => 'Can view leave application',
            'edit_leave_application'    => 'Can edit leave application',
            'approve_leave_application' => 'Can approve leave application',
        ],

        'finance_management' => [
            'view_payroll_management'           => 'Can view payroll management',
            'view_salary_adjustment'            => 'Can view salary adjustment',
            'view_reimbursement_application'    => 'Can view reimbursement application',
            'edit_payroll_management'           => 'Can edit payroll management',
            'edit_salary_adjustment'            => 'Can edit salary adjustment',
            'edit_reimbursement_application'    => 'Can edit reimbursement application',
            'approve_payroll_management'        => 'Can approve payroll management',
            'approve_salary_adjustment'         => 'Can approve salary adjustment',
            'approve_reimbursement_application' => 'Can approve reimbursement application',
        ],

        'tax_management' => [
            'view_tax_forms'              => 'Can view tax forms',
            'view_employee_tax_status'    => 'Can view employee tax status',
            'edit_tax_forms'              => 'Can edit tax forms',
            'edit_employee_tax_status'    => 'Can edit employee tax status',
            'approve_tax_forms'           => 'Can approve tax forms',
            'approve_employee_tax_status' => 'Can approve employee tax status',
        ],

        'policies_and_announcements' => [
            'view_news_and_announcements'    => 'Can view news and announcements',
            'view_employee_handbook'         => 'Can view employee handbook',
            'edit_news_and_announcements'    => 'Can edit news and announcements',
            'edit_employee_handbook'         => 'Can edit employee handbook',
            'approve_news_and_announcements' => 'Can approve news and announcements',
            'approve_employee_handbook'      => 'Can approve employee handbook',
        ],

        'category' => [
            'company_management'         => 'Company management',
            'attendance_management'      => 'Attendance management',
            'work_management'            => 'Work management',
            'leave_management'           => 'Leave management',
            'finance_management'         => 'Finance management',
            'tax_management'             => 'Tax management',
            'policies_and_announcements' => 'Policies, rules, and management',
        ]
    ],
    'shop'                       => [
        'is_primary' => [
            'no'  => 'Branch',
            'yes' => 'Main store',
        ]
    ],
    'hong_kong_leave'            => [
        'reason' => [
            'to_origin'  => 'Return to origin',
            'secondment' => 'Secondment to elsewhere',
            'emigration' => 'Emigration',
            'others'     => 'Others',
        ],
    ],
    'tax_form'                   => [
        'tax_form_category'      => [
            'ir56b' => 'IR56B',
            'ir56f' => 'IR56F',
            'ir56e' => 'IR56E',
            'ir56g' => 'IR56G',
            'ir56m' => 'IR56M',
        ],
        'tax_form_category_desc' => [
            'ir56b' => 'IR56B-Employer’s return of remuneration and pensions',
            'ir56f' => 'IR56F-Notification by an employer of an employee who is about to cease to be employed',
            'ir56e' => 'IR56E-Notification by an employer of an employee who commences to be employed',
            'ir56g' => 'IR56G-Notification by an employer of an employee who is about to depart from hong kong',
            'ir56m' => 'IR56M-Notification of remuneration paid to persons other than employees',
        ],
        'form_type'              => [
            'original'      => 'Original',
            'additional'    => 'Additional',
            'replacement'   => 'Replacement',
            'supplementary' => 'Supplementary',
        ],
        'form_format'            => [
            'xml' => 'XML',
            'pdf' => 'PDF',
        ]
    ]
];
