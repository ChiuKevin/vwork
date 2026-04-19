<?php

namespace App\Constants;

class AttendanceRule
{
    // Status
    const STATUS_TEXT = [
        General::ENABLED  => 'enabled',
        General::DISABLED => 'disabled',
    ];

    const STATUS = [
        'enabled'  => General::ENABLED,
        'disabled' => General::DISABLED,
    ];

    // Base Time
    const BASE_TIME_CONTRACT = 0;
    const BASE_TIME_WORK     = 1;

    const BASE_TIME_TEXT = [
        self::BASE_TIME_CONTRACT => 'contract',
        self::BASE_TIME_WORK     => 'work',
    ];

    const BASE_TIME = [
        'contract' => self::BASE_TIME_CONTRACT,
        'work'     => self::BASE_TIME_WORK,
    ];

    const LATE_RESTRICTION_TEXT = [
        General::NO  => 'no',
        General::YES => 'yes',
    ];

    const LATE_RESTRICTION = [
        'no'  => General::NO,
        'yes' => General::YES,
    ];

    const LATE_PENALTY_TEXT = [
        General::NO  => 'no',
        General::YES => 'yes',
    ];

    const LATE_PENALTY = [
        'no'  => General::NO,
        'yes' => General::YES,
    ];

    // Late Deduction Method
    const LATE_DEDUCTION_METHOD_MINUTES = 0;
    const LATE_DEDUCTION_METHOD_DAY     = 1;

    const LATE_DEDUCTION_METHOD_TEXT = [
        self::LATE_DEDUCTION_METHOD_MINUTES => 'minutes',
        self::LATE_DEDUCTION_METHOD_DAY     => 'day',
    ];

    const LATE_DEDUCTION_METHOD = [
        'minutes' => self::LATE_DEDUCTION_METHOD_MINUTES,
        'day'     => self::LATE_DEDUCTION_METHOD_DAY,
    ];

    const EARLY_LEAVE_RESTRICTION_TEXT = [
        General::NO  => 'no',
        General::YES => 'yes',
    ];

    const EARLY_LEAVE_RESTRICTION = [
        'no'  => General::NO,
        'yes' => General::YES,
    ];

    const EARLY_LEAVE_PENALTY_TEXT = [
        General::NO  => 'no',
        General::YES => 'yes',
    ];

    const EARLY_LEAVE_PENALTY = [
        'no'  => General::NO,
        'yes' => General::YES,
    ];

    // Early Leave Deduction Method
    const EARLY_LEAVE_DEDUCTION_METHOD_MINUTES = 0;
    const EARLY_LEAVE_DEDUCTION_METHOD_DAY     = 1;

    const EARLY_LEAVE_DEDUCTION_METHOD_TEXT = [
        self::EARLY_LEAVE_DEDUCTION_METHOD_MINUTES => 'minutes',
        self::EARLY_LEAVE_DEDUCTION_METHOD_DAY     => 'day',
    ];

    const EARLY_LEAVE_DEDUCTION_METHOD = [
        'minutes' => self::EARLY_LEAVE_DEDUCTION_METHOD_MINUTES,
        'day'     => self::EARLY_LEAVE_DEDUCTION_METHOD_DAY,
    ];

    const ABSENT_RESTRICTION_TEXT = [
        General::NO  => 'no',
        General::YES => 'yes',
    ];

    const ABSENT_RESTRICTION = [
        'no'  => General::NO,
        'yes' => General::YES,
    ];

    const ABSENT_PENALTY_TEXT = [
        General::NO  => 'no',
        General::YES => 'yes',
    ];

    const ABSENT_PENALTY = [
        'no'  => General::NO,
        'yes' => General::YES,
    ];

    // Absent Deduction Method
    const ABSENT_DEDUCTION_METHOD_MINUTES = 0;
    const ABSENT_DEDUCTION_METHOD_DAY     = 1;

    const ABSENT_DEDUCTION_METHOD_TEXT = [
        self::ABSENT_DEDUCTION_METHOD_MINUTES => 'minutes',
        self::ABSENT_DEDUCTION_METHOD_DAY     => 'day',
    ];

    const ABSENT_DEDUCTION_METHOD = [
        'minutes' => self::ABSENT_DEDUCTION_METHOD_MINUTES,
        'day'     => self::ABSENT_DEDUCTION_METHOD_DAY,
    ];

    public static function getBaseTimeOptions()
    {
        return [
            'contract' => __('translations.attendance_rule.base_time.contract'),
            'work'     => __('translations.attendance_rule.base_time.work'),
        ];
    }

    public static function getLateDeductionMethodOptions()
    {
        return [
            'minutes' => __('translations.attendance_rule.late_deduction_method.minutes'),
            'day'     => __('translations.attendance_rule.late_deduction_method.day'),
        ];
    }
}

