<?php

namespace App\Constants;

class ShiftRule
{
    const STATUS_TEXT = [
        General::DISABLED => 'disabled',
        General::ENABLED  => 'enabled',
    ];

    const STATUS = [
        'disabled' => General::DISABLED,
        'enabled'  => General::ENABLED,
    ];

    // Type
    const TYPE_WEEKDAY        = 0;
    const TYPE_WEEKEND        = 1;
    const TYPE_HOLIDAY        = 2;
    const TYPE_PUBLIC_HOLIDAY = 3;

    const TYPE_TEXT = [
        self::TYPE_WEEKDAY        => 'weekday',
        self::TYPE_WEEKEND        => 'weekend',
        self::TYPE_HOLIDAY        => 'holiday',
        self::TYPE_PUBLIC_HOLIDAY => 'public_holiday',
    ];

    const TYPE = [
        'weekday'        => self::TYPE_WEEKDAY,
        'weekend'        => self::TYPE_WEEKEND,
        'holiday'        => self::TYPE_HOLIDAY,
        'public_holiday' => self::TYPE_PUBLIC_HOLIDAY,
    ];

    // Employment Mode
    const EMPLOYMENT_MODE_FULL_TIME  = 0;
    const EMPLOYMENT_MODE_PART_TIME  = 1;
    const EMPLOYMENT_MODE_FREELANCER = 2;

    const EMPLOYMENT_MODE_TEXT = [
        self::EMPLOYMENT_MODE_FULL_TIME  => 'full_time',
        self::EMPLOYMENT_MODE_PART_TIME  => 'part_time',
        self::EMPLOYMENT_MODE_FREELANCER => 'freelancer',
    ];

    const EMPLOYMENT_MODE = [
        'full_time'  => self::EMPLOYMENT_MODE_FULL_TIME,
        'part_time'  => self::EMPLOYMENT_MODE_PART_TIME,
        'freelancer' => self::EMPLOYMENT_MODE_FREELANCER,
    ];

    // Shift Mode
    const SHIFT_MODE_FIXED    = 0;
    const SHIFT_MODE_ROTATING = 1;
    const SHIFT_MODE_CUSTOM   = 2;

    const SHIFT_MODE_TEXT = [
        self::SHIFT_MODE_FIXED    => 'fixed',
        self::SHIFT_MODE_ROTATING => 'rotating',
        self::SHIFT_MODE_CUSTOM   => 'custom'
    ];

    const SHIFT_MODE = [
        'fixed'    => self::SHIFT_MODE_FIXED,
        'rotating' => self::SHIFT_MODE_ROTATING,
        'custom'   => self::SHIFT_MODE_CUSTOM
    ];

    public static function getTypeOptions()
    {
        return [
            'weekday'        => __('translations.shift_rule.type.weekday'),
            'weekend'        => __('translations.shift_rule.type.weekend'),
            'holiday'        => __('translations.shift_rule.type.holiday'),
            'public_holiday' => __('translations.shift_rule.type.public_holiday'),
        ];
    }

    public static function getEmploymentModeOptions()
    {
        return [
            'full_time'  => __('translations.shift_rule.employment_mode.full_time'),
            'part_time'  => __('translations.shift_rule.employment_mode.part_time'),
            'freelancer' => __('translations.shift_rule.employment_mode.freelancer'),
        ];
    }

    public static function getShiftModeOptions()
    {
        return [
            'fixed'    => __('translations.shift_rule.shift_mode.fixed'),
            'rotating' => __('translations.shift_rule.shift_mode.rotating'),
            'custom'   => __('translations.shift_rule.shift_mode.custom'),
        ];
    }
}
