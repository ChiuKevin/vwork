<?php

namespace App\Constants;

class General
{
    const NO  = 0;
    const YES = 1;

    const YES_OR_NO = [
        'no'  => self::NO,
        'yes' => self::YES,
    ];

    const YES_OR_NO_TEXT = [
        self::NO  => 'no',
        self::YES => 'yes',
    ];

    const INACTIVE = 0;
    const ACTIVE   = 1;
    const PENDING  = 2;

    const STATUS = [
        'inactive' => self::INACTIVE,
        'active'   => self::ACTIVE,
        'pending'  => self::PENDING,
    ];

    const STATUS_TEXT = [
        self::INACTIVE => 'inactive',
        self::ACTIVE   => 'active',
        self::PENDING  => 'pending',
    ];

    const DISABLED = 0;
    const ENABLED  = 1;

    // Monthly/Hourly
    const TYPE_MONTHLY = 0;
    const TYPE_HOURLY  = 1;

    // 1 month to 2 years
    const PERIOD_OTHER     = 0;
    const PERIOD_1_MONTH   = 1;
    const PERIOD_2_MONTHS  = 2;
    const PERIOD_3_MONTHS  = 3;
    const PERIOD_4_MONTHS  = 4;
    const PERIOD_5_MONTHS  = 5;
    const PERIOD_6_MONTHS  = 6;
    const PERIOD_7_MONTHS  = 7;
    const PERIOD_8_MONTHS  = 8;
    const PERIOD_9_MONTHS  = 9;
    const PERIOD_10_MONTHS = 10;
    const PERIOD_11_MONTHS = 11;
    const PERIOD_1_YEAR    = 12;
    const PERIOD_2_YEARS   = 24;

    const MONTH_JANUARY   = 0;
    const MONTH_FEBRUARY  = 1;
    const MONTH_MARCH     = 2;
    const MONTH_APRIL     = 3;
    const MONTH_MAY       = 4;
    const MONTH_JUNE      = 5;
    const MONTH_JULY      = 6;
    const MONTH_AUGUST    = 7;
    const MONTH_SEPTEMBER = 8;
    const MONTH_OCTOBER   = 9;
    const MONTH_NOVEMBER  = 10;
    const MONTH_DECEMBER  = 11;

    public static function getYesOrNoOptions()
    {
        return [
            'no'  => __('translations.general.no'),
            'yes' => __('translations.general.yes'),
        ];
    }

    public static function getStatusOptions()
    {
        return [
            'inactive' => __('translations.general.status.inactive'),
            'active'   => __('translations.general.status.active'),
            'pending'  => __('translations.general.status.pending'),
        ];
    }

    public static function getEnabledOrDisabledOptions()
    {
        return [
            'disabled' => __('translations.general.disabled'),
            'enabled'  => __('translations.general.enabled'),
        ];
    }
}
