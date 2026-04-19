<?php

namespace App\Constants;

class EmployeeWorkDetail
{
    const STATUS_INACTIVE = General::INACTIVE;
    const STATUS_ACTIVE   = General::ACTIVE;
    const STATUS_PENDING  = General::PENDING;

    // employment_status
    const STATUS = [
        'inactive' => self::STATUS_INACTIVE,
        'active'   => self::STATUS_ACTIVE,
        'pending'  => self::STATUS_PENDING,
    ];

    const STATUS_TEXT = [
        self::STATUS_INACTIVE => 'inactive',
        self::STATUS_ACTIVE   => 'active',
        self::STATUS_PENDING  => 'pending',
    ];

    const PROBATION_PERIOD_1_MONTH  = General::PERIOD_1_MONTH;
    const PROBATION_PERIOD_2_MONTHS = General::PERIOD_2_MONTHS;
    const PROBATION_PERIOD_3_MONTHS = General::PERIOD_3_MONTHS;
    const PROBATION_PERIOD_4_MONTHS = General::PERIOD_4_MONTHS;
    const PROBATION_PERIOD_5_MONTHS = General::PERIOD_5_MONTHS;
    const PROBATION_PERIOD_6_MONTHS = General::PERIOD_6_MONTHS;

    // probation_period
    const PROBATION_PERIOD = [
        '1_month'  => self::PROBATION_PERIOD_1_MONTH,
        '2_months' => self::PROBATION_PERIOD_2_MONTHS,
        '3_months' => self::PROBATION_PERIOD_3_MONTHS,
        '4_months' => self::PROBATION_PERIOD_4_MONTHS,
        '5_months' => self::PROBATION_PERIOD_5_MONTHS,
        '6_months' => self::PROBATION_PERIOD_6_MONTHS,
    ];

    const PROBATION_PERIOD_TEXT = [
        self::PROBATION_PERIOD_1_MONTH  => '1_month',
        self::PROBATION_PERIOD_2_MONTHS => '2_months',
        self::PROBATION_PERIOD_3_MONTHS => '3_months',
        self::PROBATION_PERIOD_4_MONTHS => '4_months',
        self::PROBATION_PERIOD_5_MONTHS => '5_months',
        self::PROBATION_PERIOD_6_MONTHS => '6_months',
    ];

    // notice_period
    const NOTICE_PERIOD_1_MONTH  = General::PERIOD_1_MONTH;
    const NOTICE_PERIOD_2_MONTHS = General::PERIOD_2_MONTHS;
    const NOTICE_PERIOD_3_MONTHS = General::PERIOD_3_MONTHS;
    const NOTICE_PERIOD_4_MONTHS = General::PERIOD_4_MONTHS;
    const NOTICE_PERIOD_5_MONTHS = General::PERIOD_5_MONTHS;
    const NOTICE_PERIOD_6_MONTHS = General::PERIOD_6_MONTHS;

    const NOTICE_PERIOD = [
        '1_month'  => self::NOTICE_PERIOD_1_MONTH,
        '2_months' => self::NOTICE_PERIOD_2_MONTHS,
        '3_months' => self::NOTICE_PERIOD_3_MONTHS,
        '4_months' => self::NOTICE_PERIOD_4_MONTHS,
        '5_months' => self::NOTICE_PERIOD_5_MONTHS,
        '6_months' => self::NOTICE_PERIOD_6_MONTHS,
    ];

    const NOTICE_PERIOD_TEXT = [
        self::NOTICE_PERIOD_1_MONTH  => '1_month',
        self::NOTICE_PERIOD_2_MONTHS => '2_months',
        self::NOTICE_PERIOD_3_MONTHS => '3_months',
        self::NOTICE_PERIOD_4_MONTHS => '4_months',
        self::NOTICE_PERIOD_5_MONTHS => '5_months',
        self::NOTICE_PERIOD_6_MONTHS => '6_months',
    ];

    // Resignation Reason
    const RESIGNATION_REASON_RESIGN          = 1;
    const RESIGNATION_REASON_RETIRE          = 2;
    const RESIGNATION_REASON_DISMISSAL       = 3;
    const RESIGNATION_REASON_DIE             = 4;
    const RESIGNATION_REASON_LEAVE_HONG_KONG = 5;

    const RESIGNATION_REASON = [
        'resign'          => self::RESIGNATION_REASON_RESIGN,
        'retire'          => self::RESIGNATION_REASON_RETIRE,
        'dismissal'       => self::RESIGNATION_REASON_DISMISSAL,
        'die'             => self::RESIGNATION_REASON_DIE,
        'leave_hong_kong' => self::RESIGNATION_REASON_LEAVE_HONG_KONG,
    ];

    const RESIGNATION_REASON_TEXT = [
        self::RESIGNATION_REASON_RESIGN          => 'resign',
        self::RESIGNATION_REASON_RETIRE          => 'retire',
        self::RESIGNATION_REASON_DISMISSAL       => 'dismissal',
        self::RESIGNATION_REASON_DIE             => 'die',
        self::RESIGNATION_REASON_LEAVE_HONG_KONG => 'leave_hong_kong',
    ];

    // long_service_award
    const LONG_SERVICE_AWARD_NO  = General::NO;
    const LONG_SERVICE_AWARD_YES = General::YES;

    const LONG_SERVICE_AWARD = [
        'no'  => self::LONG_SERVICE_AWARD_NO,
        'yes' => self::LONG_SERVICE_AWARD_YES,
    ];

    const LONG_SERVICE_AWARD_TEXT = [
        self::LONG_SERVICE_AWARD_NO  => 'no',
        self::LONG_SERVICE_AWARD_YES => 'yes',
    ];

    // Resignation Payment Method
    const RESIGNATION_PAYMENT_METHOD_BANK_TRANSFER = 0;
    const RESIGNATION_PAYMENT_METHOD_CHEQUE        = 1;

    const RESIGNATION_PAYMENT_METHOD = [
        'bank_transfer' => self::RESIGNATION_PAYMENT_METHOD_BANK_TRANSFER,
        'cheque'        => self::RESIGNATION_PAYMENT_METHOD_CHEQUE,
    ];

    const RESIGNATION_PAYMENT_METHOD_TEXT = [
        self::RESIGNATION_PAYMENT_METHOD_BANK_TRANSFER => 'bank_transfer',
        self::RESIGNATION_PAYMENT_METHOD_CHEQUE        => 'cheque',
    ];

    // Contract Mode
    const CONTRACT_MODE_PERMANENT = 0;
    const CONTRACT_MODE_TEMPORARY = 1;
    const CONTRACT_MODE_CONTRACT  = 2;

    const CONTRACT_MODE = [
        'permanent' => self::CONTRACT_MODE_PERMANENT,
        'temporary' => self::CONTRACT_MODE_TEMPORARY,
        'contract'  => self::CONTRACT_MODE_CONTRACT,
    ];

    const CONTRACT_MODE_TEXT = [
        self::CONTRACT_MODE_PERMANENT => 'permanent',
        self::CONTRACT_MODE_TEMPORARY => 'temporary',
        self::CONTRACT_MODE_CONTRACT  => 'contract',
    ];

    // contract_term
    const CONTRACT_TERM_PERIOD_1_MONTH   = General::PERIOD_1_MONTH;
    const CONTRACT_TERM_PERIOD_2_MONTHS  = General::PERIOD_2_MONTHS;
    const CONTRACT_TERM_PERIOD_3_MONTHS  = General::PERIOD_3_MONTHS;
    const CONTRACT_TERM_PERIOD_4_MONTHS  = General::PERIOD_4_MONTHS;
    const CONTRACT_TERM_PERIOD_5_MONTHS  = General::PERIOD_5_MONTHS;
    const CONTRACT_TERM_PERIOD_6_MONTHS  = General::PERIOD_6_MONTHS;
    const CONTRACT_TERM_PERIOD_7_MONTHS  = General::PERIOD_7_MONTHS;
    const CONTRACT_TERM_PERIOD_8_MONTHS  = General::PERIOD_8_MONTHS;
    const CONTRACT_TERM_PERIOD_9_MONTHS  = General::PERIOD_9_MONTHS;
    const CONTRACT_TERM_PERIOD_10_MONTHS = General::PERIOD_10_MONTHS;
    const CONTRACT_TERM_PERIOD_11_MONTHS = General::PERIOD_11_MONTHS;
    const CONTRACT_TERM_PERIOD_1_YEAR    = General::PERIOD_1_YEAR;
    const CONTRACT_TERM_PERIOD_2_YEARS   = General::PERIOD_2_YEARS;


    const CONTRACT_TERM = [
        '1_month'   => self::CONTRACT_TERM_PERIOD_1_MONTH,
        '2_months'  => self::CONTRACT_TERM_PERIOD_2_MONTHS,
        '3_months'  => self::CONTRACT_TERM_PERIOD_3_MONTHS,
        '4_months'  => self::CONTRACT_TERM_PERIOD_4_MONTHS,
        '5_months'  => self::CONTRACT_TERM_PERIOD_5_MONTHS,
        '6_months'  => self::CONTRACT_TERM_PERIOD_6_MONTHS,
        '7_months'  => self::CONTRACT_TERM_PERIOD_7_MONTHS,
        '8_months'  => self::CONTRACT_TERM_PERIOD_8_MONTHS,
        '9_months'  => self::CONTRACT_TERM_PERIOD_9_MONTHS,
        '10_months' => self::CONTRACT_TERM_PERIOD_10_MONTHS,
        '11_months' => self::CONTRACT_TERM_PERIOD_11_MONTHS,
        '1_year'    => self::CONTRACT_TERM_PERIOD_1_YEAR,
        '2_years'   => self::CONTRACT_TERM_PERIOD_2_YEARS,
    ];

    const CONTRACT_TERM_TEXT = [
        self::CONTRACT_TERM_PERIOD_1_MONTH   => '1_month',
        self::CONTRACT_TERM_PERIOD_2_MONTHS  => '2_months',
        self::CONTRACT_TERM_PERIOD_3_MONTHS  => '3_months',
        self::CONTRACT_TERM_PERIOD_4_MONTHS  => '4_months',
        self::CONTRACT_TERM_PERIOD_5_MONTHS  => '5_months',
        self::CONTRACT_TERM_PERIOD_6_MONTHS  => '6_months',
        self::CONTRACT_TERM_PERIOD_7_MONTHS  => '7_months',
        self::CONTRACT_TERM_PERIOD_8_MONTHS  => '8_months',
        self::CONTRACT_TERM_PERIOD_9_MONTHS  => '9_months',
        self::CONTRACT_TERM_PERIOD_10_MONTHS => '10_months',
        self::CONTRACT_TERM_PERIOD_11_MONTHS => '11_months',
        self::CONTRACT_TERM_PERIOD_1_YEAR    => '1_year',
        self::CONTRACT_TERM_PERIOD_2_YEARS   => '2_years',
    ];

    // special_shift_salary
    const SPECIAL_SHIFT_SALARY_NO  = General::NO;
    const SPECIAL_SHIFT_SALARY_YES = General::YES;
    const SPECIAL_SHIFT_SALARY     = [
        'no'  => self::SPECIAL_SHIFT_SALARY_NO,
        'yes' => self::SPECIAL_SHIFT_SALARY_YES,
    ];

    const SPECIAL_SHIFT_SALARY_TEXT = [
        self::SPECIAL_SHIFT_SALARY_NO  => 'no',
        self::SPECIAL_SHIFT_SALARY_YES => 'yes',
    ];

    // is_paid 僱主專用，是否受薪 (0: 否, 1: 是)
    const IS_PAID_NO  = General::NO;
    const IS_PAID_YES = General::YES;
    const IS_PAID     = [
        'no'  => self::IS_PAID_NO,
        'yes' => self::IS_PAID_YES,
    ];

    const IS_PAID_TEXT = [
        self::IS_PAID_NO  => 'no',
        self::IS_PAID_YES => 'yes',
    ];

    // salary_type
    const SALARY_TYPE_MONTHLY = General::TYPE_MONTHLY;
    const SALARY_TYPE_HOURLY  = General::TYPE_HOURLY;
    const SALARY_TYPE         = [
        'monthly' => self::SALARY_TYPE_MONTHLY,
        'hourly'  => self::SALARY_TYPE_HOURLY,
    ];

    const SALARY_TYPE_TEXT = [
        self::SALARY_TYPE_MONTHLY => 'monthly',
        self::SALARY_TYPE_HOURLY  => 'hourly',
    ];

    // salary_payment_method
    const SALARY_PAYMENT_METHOD_BANK_TRANSFER = 0;
    const SALARY_PAYMENT_METHOD_CHEQUE        = 1;
    const SALARY_PAYMENT_METHOD_CASH          = 2;

    const SALARY_PAYMENT_METHOD = [
        'bank_transfer' => self::SALARY_PAYMENT_METHOD_BANK_TRANSFER,
        'cheque'        => self::SALARY_PAYMENT_METHOD_CHEQUE,
        'cash'          => self::SALARY_PAYMENT_METHOD_CASH,
    ];

    const SALARY_PAYMENT_METHOD_TEXT = [
        self::SALARY_PAYMENT_METHOD_BANK_TRANSFER => 'bank_transfer',
        self::SALARY_PAYMENT_METHOD_CHEQUE        => 'cheque',
        self::SALARY_PAYMENT_METHOD_CASH          => 'cash',
    ];

// attendance_available_modes
    const CLOCKING_METHOD_APP           = 0;
    const CLOCKING_METHOD_PHYSICAL_CARD = 1;

    const CLOCKING_METHOD = [
        'app'           => self::CLOCKING_METHOD_APP,
        'physical_card' => self::CLOCKING_METHOD_PHYSICAL_CARD,
    ];

    const CLOCKING_METHOD_TEXT = [
        self::CLOCKING_METHOD_APP           => 'app',
        self::CLOCKING_METHOD_PHYSICAL_CARD => 'physical_card',
    ];

    // work_from_home
    const WORK_FROM_HOME_NO  = General::NO;
    const WORK_FROM_HOME_YES = General::YES;
    const WORK_FROM_HOME     = [
        'no'  => self::WORK_FROM_HOME_NO,
        'yes' => self::WORK_FROM_HOME_YES,
    ];

    const WORK_FROM_HOME_TEXT = [
        self::WORK_FROM_HOME_NO  => 'no',
        self::WORK_FROM_HOME_YES => 'yes',
    ];

    public static function getEmploymentStatusOptions()
    {
        return [
            'active'   => __('translations.employee_work_detail.employment_status.active'),
            'inactive' => __('translations.employee_work_detail.employment_status.inactive'),
            'pending'  => __('translations.employee_work_detail.employment_status.pending'),
        ];
    }

    public static function getProbationPeriodOptions()
    {
        return [
            '1_month'  => __('translations.employee_work_detail.probation_period.1_month'),
            '2_months' => __('translations.employee_work_detail.probation_period.2_months'),
            '3_months' => __('translations.employee_work_detail.probation_period.3_months'),
            '4_months' => __('translations.employee_work_detail.probation_period.4_months'),
            '5_months' => __('translations.employee_work_detail.probation_period.5_months'),
            '6_months' => __('translations.employee_work_detail.probation_period.6_months'),
        ];
    }

    public static function getNoticePeriodOptions()
    {
        return [
            '1_month'  => __('translations.employee_work_detail.notice_period.1_month'),
            '2_months' => __('translations.employee_work_detail.notice_period.2_months'),
            '3_months' => __('translations.employee_work_detail.notice_period.3_months'),
            '4_months' => __('translations.employee_work_detail.notice_period.4_months'),
            '5_months' => __('translations.employee_work_detail.notice_period.5_months'),
            '6_months' => __('translations.employee_work_detail.notice_period.6_months'),
        ];
    }

    public static function getResignationReasonOptions()
    {
        return [
            'resign'          => __('translations.employee_work_detail.resignation_reason.resign'),
            'retire'          => __('translations.employee_work_detail.resignation_reason.retire'),
            'dismissal'       => __('translations.employee_work_detail.resignation_reason.dismissal'),
            'die'             => __('translations.employee_work_detail.resignation_reason.die'),
            'leave_hong_kong' => __('translations.employee_work_detail.resignation_reason.leave_hong_kong'),
        ];
    }

    public static function getResignationPaymentMethodOptions()
    {
        return [
            'bank_transfer' => __('translations.employee_work_detail.resignation_payment_method.bank_transfer'),
            'cheque'        => __('translations.employee_work_detail.resignation_payment_method.cheque'),
        ];
    }

    public static function getContractModeOptions()
    {
        return [
            'permanent' => __('translations.employee_work_detail.contract_mode.permanent'),
            'temporary' => __('translations.employee_work_detail.contract_mode.temporary'),
            'contract'  => __('translations.employee_work_detail.contract_mode.contract'),
        ];
    }

    public static function getContractTermOptions()
    {
        return [
            '1_month'   => __('translations.employee_work_detail.contract_term.1_month'),
            '2_months'  => __('translations.employee_work_detail.contract_term.2_months'),
            '3_months'  => __('translations.employee_work_detail.contract_term.3_months'),
            '4_months'  => __('translations.employee_work_detail.contract_term.4_months'),
            '5_months'  => __('translations.employee_work_detail.contract_term.5_months'),
            '6_months'  => __('translations.employee_work_detail.contract_term.6_months'),
            '7_months'  => __('translations.employee_work_detail.contract_term.7_months'),
            '8_months'  => __('translations.employee_work_detail.contract_term.8_months'),
            '9_months'  => __('translations.employee_work_detail.contract_term.9_months'),
            '10_months' => __('translations.employee_work_detail.contract_term.10_months'),
            '11_months' => __('translations.employee_work_detail.contract_term.11_months'),
            '1_year'    => __('translations.employee_work_detail.contract_term.1_year'),
            '2_years'   => __('translations.employee_work_detail.contract_term.2_years'),
        ];
    }

    public static function getSalaryTypeOptions()
    {
        return [
            'monthly' => __('translations.employee_work_detail.salary_type.monthly'),
            'hourly'  => __('translations.employee_work_detail.salary_type.hourly'),
        ];
    }

    public static function getSalaryPaymentMethodOptions()
    {
        return [
            'bank_transfer' => __('translations.employee_work_detail.salary_payment_method.bank_transfer'),
            'cheque'        => __('translations.employee_work_detail.salary_payment_method.cheque'),
            'cash'          => __('translations.employee_work_detail.salary_payment_method.cash'),
        ];
    }

    public static function getAttendanceAvailableModeOptions()
    {
        return [
            'app'           => __('translations.employee_work_detail.attendance_available_mode.app'),
            'physical_card' => __('translations.employee_work_detail.attendance_available_mode.physical_card'),
        ];
    }
}
