<?php

namespace App\Constants;

class SalaryType
{
    // Category
    const CATEGORY_BASIC  = 0;
    const CATEGORY_BONUS  = 1;
    const CATEGORY_DEDUCT = 2;

    const CATEGORY_TEXT = [
        self::CATEGORY_BASIC  => 'basic',
        self::CATEGORY_BONUS  => 'bonus',
        self::CATEGORY_DEDUCT => 'deduct',
    ];

    const CATEGORY = [
        'basic'  => self::CATEGORY_BASIC,
        'bonus'  => self::CATEGORY_BONUS,
        'deduct' => self::CATEGORY_DEDUCT,
    ];

    // Nature
    const NATURE_STATUTORY = 0;
    const NATURE_CUSTOM    = 1;

    const NATURE_TEXT = [
        self::NATURE_STATUTORY => 'statutory',
        self::NATURE_CUSTOM    => 'custom',
    ];

    const NATURE = [
        'statutory' => self::NATURE_STATUTORY,
        'custom'    => self::NATURE_CUSTOM,
    ];

    // Calculation Method
    const CALCULATION_METHOD_INDIVIDUAL                = 0;
    const CALCULATION_METHOD_FIXED_AMOUNT              = 1;
    const CALCULATION_METHOD_WITH_LIMIT                = 2;
    const CALCULATION_METHOD_SALARY_BASIS_X            = 3;
    const CALCULATION_METHOD_INCOME_RELATED            = 4;
    const CALCULATION_METHOD_NOTICE_PERIOD_AVERAGE     = 5;
    const CALCULATION_METHOD_FINAL_MONTH_SERVICE_YEARS = 6;
    const CALCULATION_METHOD_LATE_DEDUCTION            = 7;
    const CALCULATION_METHOD_OVERTIME                  = 8;

    const CALCULATION_METHOD_TEXT = [
        self::CALCULATION_METHOD_INDIVIDUAL                => 'individual',
        self::CALCULATION_METHOD_FIXED_AMOUNT              => 'fixed_amount',
        self::CALCULATION_METHOD_WITH_LIMIT                => 'with_limit',
        self::CALCULATION_METHOD_SALARY_BASIS_X            => 'salary_basis_x',
        self::CALCULATION_METHOD_INCOME_RELATED            => 'income_related',
        self::CALCULATION_METHOD_NOTICE_PERIOD_AVERAGE     => 'notice_period_average',
        self::CALCULATION_METHOD_FINAL_MONTH_SERVICE_YEARS => 'final_month_service_years',
        self::CALCULATION_METHOD_LATE_DEDUCTION            => 'late_deduction',
        self::CALCULATION_METHOD_OVERTIME                  => 'overtime',
    ];

    const CALCULATION_METHOD = [
        'individual'                => self::CALCULATION_METHOD_INDIVIDUAL,
        'fixed_amount'              => self::CALCULATION_METHOD_FIXED_AMOUNT,
        'with_limit'                => self::CALCULATION_METHOD_WITH_LIMIT,
        'salary_basis_x'            => self::CALCULATION_METHOD_SALARY_BASIS_X,
        'income_related'            => self::CALCULATION_METHOD_INCOME_RELATED,
        'notice_period_average'     => self::CALCULATION_METHOD_NOTICE_PERIOD_AVERAGE,
        'final_month_service_years' => self::CALCULATION_METHOD_FINAL_MONTH_SERVICE_YEARS,
        'late_deduction'            => self::CALCULATION_METHOD_LATE_DEDUCTION,
        'overtime'                  => self::CALCULATION_METHOD_OVERTIME,
    ];

    // Calculation Unit
    const CALCULATION_UNIT_DAY              = 0;
    const CALCULATION_UNIT_MONTH            = 1;
    const CALCULATION_UNIT_YEAR             = 2;
    const CALCULATION_UNIT_PER_TIME         = 3;
    const CALCULATION_UNIT_UPON_ACHIEVEMENT = 4;

    const CALCULATION_UNIT_TEXT = [
        self::CALCULATION_UNIT_DAY              => 'day',
        self::CALCULATION_UNIT_MONTH            => 'month',
        self::CALCULATION_UNIT_YEAR             => 'year',
        self::CALCULATION_UNIT_PER_TIME         => 'per_time',
        self::CALCULATION_UNIT_UPON_ACHIEVEMENT => 'upon_achievement',
    ];

    const CALCULATION_UNIT = [
        'day'              => self::CALCULATION_UNIT_DAY,
        'month'            => self::CALCULATION_UNIT_MONTH,
        'year'             => self::CALCULATION_UNIT_YEAR,
        'per_time'         => self::CALCULATION_UNIT_PER_TIME,
        'upon_achievement' => self::CALCULATION_UNIT_UPON_ACHIEVEMENT,
    ];

    // Regular Payment
    const REGULAR_PAYMENT_TEXT = [
        General::NO  => 'no',
        General::YES => 'yes',
    ];

    const REGULAR_PAYMENT = [
        'no'  => General::NO,
        'yes' => General::YES,
    ];

    // Payment Cycle
    const PAYMENT_CYCLE_NONE        = 0;
    const PAYMENT_CYCLE_MONTHLY     = 1;
    const PAYMENT_CYCLE_YEARLY      = 2;
    const PAYMENT_CYCLE_TERMINATION = 3;

    const PAYMENT_CYCLE_TEXT = [
        self::PAYMENT_CYCLE_NONE        => 'none',
        self::PAYMENT_CYCLE_MONTHLY     => 'monthly',
        self::PAYMENT_CYCLE_YEARLY      => 'yearly',
        self::PAYMENT_CYCLE_TERMINATION => 'termination',
    ];

    const PAYMENT_CYCLE = [
        'none'        => self::PAYMENT_CYCLE_NONE,
        'monthly'     => self::PAYMENT_CYCLE_MONTHLY,
        'yearly'      => self::PAYMENT_CYCLE_YEARLY,
        'termination' => self::PAYMENT_CYCLE_TERMINATION,
    ];

    // Payment Cycle Month
    const PAYMENT_CYCLE_MONTH_TEXT = [
        General::MONTH_JANUARY   => 'january',
        General::MONTH_FEBRUARY  => 'february',
        General::MONTH_MARCH     => 'march',
        General::MONTH_APRIL     => 'april',
        General::MONTH_MAY       => 'may',
        General::MONTH_JUNE      => 'june',
        General::MONTH_JULY      => 'july',
        General::MONTH_AUGUST    => 'august',
        General::MONTH_SEPTEMBER => 'september',
        General::MONTH_OCTOBER   => 'october',
        General::MONTH_NOVEMBER  => 'november',
        General::MONTH_DECEMBER  => 'december',
    ];

    const PAYMENT_CYCLE_MONTH = [
        'january'   => General::MONTH_JANUARY,
        'february'  => General::MONTH_FEBRUARY,
        'march'     => General::MONTH_MARCH,
        'april'     => General::MONTH_APRIL,
        'may'       => General::MONTH_MAY,
        'june'      => General::MONTH_JUNE,
        'july'      => General::MONTH_JULY,
        'august'    => General::MONTH_AUGUST,
        'september' => General::MONTH_SEPTEMBER,
        'october'   => General::MONTH_OCTOBER,
        'november'  => General::MONTH_NOVEMBER,
        'december'  => General::MONTH_DECEMBER,
    ];

    // Qualification Effective Time
    const QUALIFICATION_EFFECTIVE_TIME_NONE               = 0;
    const QUALIFICATION_EFFECTIVE_TIME_AFTER_JOINING      = 1;
    const QUALIFICATION_EFFECTIVE_TIME_AFTER_PROBATION    = 2;
    const QUALIFICATION_EFFECTIVE_TIME_AT_TERMINATION     = 3;
    const QUALIFICATION_EFFECTIVE_TIME_AFTER_WORKING_FULL = 4;

    const QUALIFICATION_EFFECTIVE_TIME_TEXT = [
        self::QUALIFICATION_EFFECTIVE_TIME_NONE               => 'none',
        self::QUALIFICATION_EFFECTIVE_TIME_AFTER_JOINING      => 'after_joining',
        self::QUALIFICATION_EFFECTIVE_TIME_AFTER_PROBATION    => 'after_probation',
        self::QUALIFICATION_EFFECTIVE_TIME_AT_TERMINATION     => 'at_termination',
        self::QUALIFICATION_EFFECTIVE_TIME_AFTER_WORKING_FULL => 'after_working_full',
    ];

    const QUALIFICATION_EFFECTIVE_TIME = [
        'none'               => self::QUALIFICATION_EFFECTIVE_TIME_NONE,
        'after_joining'      => self::QUALIFICATION_EFFECTIVE_TIME_AFTER_JOINING,
        'after_probation'    => self::QUALIFICATION_EFFECTIVE_TIME_AFTER_PROBATION,
        'at_termination'     => self::QUALIFICATION_EFFECTIVE_TIME_AT_TERMINATION,
        'after_working_full' => self::QUALIFICATION_EFFECTIVE_TIME_AFTER_WORKING_FULL,
    ];

    // Qualification Effective Unit
    const QUALIFICATION_EFFECTIVE_UNIT_DAY   = 0;
    const QUALIFICATION_EFFECTIVE_UNIT_MONTH = 1;
    const QUALIFICATION_EFFECTIVE_UNIT_YEAR  = 2;

    const QUALIFICATION_EFFECTIVE_UNIT_TEXT = [
        self::QUALIFICATION_EFFECTIVE_UNIT_DAY   => 'day',
        self::QUALIFICATION_EFFECTIVE_UNIT_MONTH => 'month',
        self::QUALIFICATION_EFFECTIVE_UNIT_YEAR  => 'year',
    ];

    const QUALIFICATION_EFFECTIVE_UNIT = [
        'day'   => self::QUALIFICATION_EFFECTIVE_UNIT_DAY,
        'month' => self::QUALIFICATION_EFFECTIVE_UNIT_MONTH,
        'year'  => self::QUALIFICATION_EFFECTIVE_UNIT_YEAR,
    ];

    // Additional Qualification
    const ADDITIONAL_QUALIFICATION_NONE                     = 0;
    const ADDITIONAL_QUALIFICATION_AGREEMENT_REQUIRED       = 1;
    const ADDITIONAL_QUALIFICATION_ATTENDANCE_PERFORMANCE   = 2;
    const ADDITIONAL_QUALIFICATION_WORK_PERFORMANCE         = 3;
    const ADDITIONAL_QUALIFICATION_WORK_DURATION_5_YEARS_UP = 4;

    const ADDITIONAL_QUALIFICATION_TEXT = [
        self::ADDITIONAL_QUALIFICATION_NONE                     => 'none',
        self::ADDITIONAL_QUALIFICATION_AGREEMENT_REQUIRED       => 'agreement_required',
        self::ADDITIONAL_QUALIFICATION_ATTENDANCE_PERFORMANCE   => 'attendance_performance',
        self::ADDITIONAL_QUALIFICATION_WORK_PERFORMANCE         => 'work_performance',
        self::ADDITIONAL_QUALIFICATION_WORK_DURATION_5_YEARS_UP => 'work_duration_5_years_up',
    ];

    const ADDITIONAL_QUALIFICATION = [
        'none'                     => self::ADDITIONAL_QUALIFICATION_NONE,
        'agreement_required'       => self::ADDITIONAL_QUALIFICATION_AGREEMENT_REQUIRED,
        'attendance_performance'   => self::ADDITIONAL_QUALIFICATION_ATTENDANCE_PERFORMANCE,
        'work_performance'         => self::ADDITIONAL_QUALIFICATION_WORK_PERFORMANCE,
        'work_duration_5_years_up' => self::ADDITIONAL_QUALIFICATION_WORK_DURATION_5_YEARS_UP,
    ];

    public static function getCategoryOptions()
    {
        return [
            'basic'  => __('translations.salary_type.category.basic'),
            'bonus'  => __('translations.salary_type.category.bonus'),
            'deduct' => __('translations.salary_type.category.deduct'),
        ];
    }

    public static function getNatureOptions()
    {
        return [
            'statutory' => __('translations.salary_type.nature.statutory'),
            'custom'    => __('translations.salary_type.nature.custom'),
        ];
    }

    public static function getCalculationMethodOptions()
    {
        return [
            'statutory' => [
                'income_related'            => __('translations.salary_type.calculation_method.income_related'),
                'notice_period_average'     => __('translations.salary_type.calculation_method.notice_period_average'),
                'final_month_service_years' => __('translations.salary_type.calculation_method.final_month_service_years'),
            ],
            'custom'    => [
                'individual'     => __('translations.salary_type.calculation_method.individual'),
                'fixed_amount'   => __('translations.salary_type.calculation_method.fixed_amount'),
                'with_limit'     => __('translations.salary_type.calculation_method.with_limit'),
                'salary_basis_x' => __('translations.salary_type.calculation_method.salary_basis_x'),
                'late_deduction' => __('translations.salary_type.calculation_method.late_deduction'),
                'overtime'       => __('translations.salary_type.calculation_method.overtime'),
            ]
        ];
    }

    public static function getCalculationUnitOptions()
    {
        return [
            'day'              => __('translations.salary_type.calculation_unit.day'),
            'month'            => __('translations.salary_type.calculation_unit.month'),
            'year'             => __('translations.salary_type.calculation_unit.year'),
            'per_time'         => __('translations.salary_type.calculation_unit.per_time'),
            'upon_achievement' => __('translations.salary_type.calculation_unit.upon_achievement'),
        ];
    }

    public static function getPaymentCycleOptions()
    {
        return [
            'none'        => __('translations.salary_type.payment_cycle.none'),
            'monthly'     => __('translations.salary_type.payment_cycle.monthly'),
            'yearly'      => __('translations.salary_type.payment_cycle.yearly'),
            'termination' => __('translations.salary_type.payment_cycle.termination'),
        ];
    }

    public static function getPaymentCycleMonthOptions()
    {
        return [
            'january'   => __('translations.general.month.january'),
            'february'  => __('translations.general.month.february'),
            'march'     => __('translations.general.month.march'),
            'april'     => __('translations.general.month.april'),
            'may'       => __('translations.general.month.may'),
            'june'      => __('translations.general.month.june'),
            'july'      => __('translations.general.month.july'),
            'august'    => __('translations.general.month.august'),
            'september' => __('translations.general.month.september'),
            'october'   => __('translations.general.month.october'),
            'november'  => __('translations.general.month.november'),
            'december'  => __('translations.general.month.december'),
        ];
    }

    public static function getQualificationEffectiveTimeOptions()
    {
        return [
            'none'               => __('translations.salary_type.qualification_effective_time.none'),
            'after_joining'      => __('translations.salary_type.qualification_effective_time.after_joining'),
            'after_probation'    => __('translations.salary_type.qualification_effective_time.after_probation'),
            'at_termination'     => __('translations.salary_type.qualification_effective_time.at_termination'),
            'after_working_full' => __('translations.salary_type.qualification_effective_time.after_working_full'),
        ];
    }

    public static function getQualificationEffectiveUnitOptions()
    {
        return [
            'day'   => __('translations.salary_type.qualification_effective_unit.day'),
            'month' => __('translations.salary_type.qualification_effective_unit.month'),
            'year'  => __('translations.salary_type.qualification_effective_unit.year'),
        ];
    }

    public static function getAdditionalQualificationOptions()
    {
        return [
            'none'                     => __('translations.salary_type.additional_qualification.none'),
            'agreement_required'       => __('translations.salary_type.additional_qualification.agreement_required'),
            'attendance_performance'   => __('translations.salary_type.additional_qualification.attendance_performance'),
            'work_performance'         => __('translations.salary_type.additional_qualification.work_performance'),
            'work_duration_5_years_up' => __('translations.salary_type.additional_qualification.work_duration_5_years_up'),
        ];
    }
}
