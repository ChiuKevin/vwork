<?php

namespace App\Constants;

class HolidayRule
{
    const STATUS_TEXT = [
        General::DISABLED => '停用',
        General::ENABLED  => '啟用',
    ];

    const STATUS = [
        'disabled' => General::DISABLED,
        'enabled'  => General::ENABLED,
    ];

    // Type
    const TYPE_PAID     = 0;
    const TYPE_UNPAID   = 1;

    const TYPE_TEXT = [
        self::TYPE_PAID   => '有薪假期',
        self::TYPE_UNPAID => '無薪假期',
    ];

    const TYPE = [
        'paid'   => self::TYPE_PAID,
        'unpaid' => self::TYPE_UNPAID,
    ];

    // Self Applicable
    const SELF_APPLICABLE_UNCERTAIN = 2;

    const SELF_APPLICABLE_TEXT = [
        General::NO        => '不可以',
        General::YES       => '可以',
        self::SELF_APPLICABLE_UNCERTAIN => '不確定',
    ];

    const SELF_APPLICABLE = [
        'no'        => General::NO,
        'yes'       => General::YES,
        'uncertain' => self::SELF_APPLICABLE_UNCERTAIN,
    ];

    // Applicable Gender
    const APPLICABLE_GENDER_ALL   = 0;
    const APPLICABLE_GENDER_MALE  = 1;
    const APPLICABLE_GENDER_FEMALE = 2;

    const APPLICABLE_GENDER_TEXT = [
        self::APPLICABLE_GENDER_ALL   => '全部',
        self::APPLICABLE_GENDER_MALE  => '男生',
        self::APPLICABLE_GENDER_FEMALE => '女生',
    ];

    const APPLICABLE_GENDER = [
        'all'   => self::APPLICABLE_GENDER_ALL,
        'male'  => self::APPLICABLE_GENDER_MALE,
        'female' => self::APPLICABLE_GENDER_FEMALE,
    ];

    // Calculation Method
    const CALCULATION_METHOD_SENIORITY     = 0;
    const CALCULATION_METHOD_FIXED_ANNUAL  = 1;
    const CALCULATION_METHOD_ONE_TIME      = 2;
    const CALCULATION_METHOD_UNLIMITED     = 3;
    const CALCULATION_METHOD_CONTINUOUS_SICK_LEAVE = 4;

    const CALCULATION_METHOD_TEXT = [
        self::CALCULATION_METHOD_SENIORITY     => '按年資調整假期',
        self::CALCULATION_METHOD_FIXED_ANNUAL  => '按年或月固定配額假期',
        self::CALCULATION_METHOD_ONE_TIME      => '一次性假期',
        self::CALCULATION_METHOD_UNLIMITED     => '無上限假期',
        self::CALCULATION_METHOD_CONTINUOUS_SICK_LEAVE => '連續性病假',
    ];

    const CALCULATION_METHOD = [
        'seniority'     => self::CALCULATION_METHOD_SENIORITY,
        'fixed_annual'  => self::CALCULATION_METHOD_FIXED_ANNUAL,
        'one_time'      => self::CALCULATION_METHOD_ONE_TIME,
        'unlimited'     => self::CALCULATION_METHOD_UNLIMITED,
        'continuous_sick_leave' => self::CALCULATION_METHOD_CONTINUOUS_SICK_LEAVE,
    ];

    const INCLUDE_NON_WORKING_DAYS_TEXT = [
        General::NO  => '不包括',
        General::YES => '包括',
    ];

    const INCLUDE_NON_WORKING_DAYS = [
        'no'  => General::NO,
        'yes' => General::YES,
    ];

    const ALLOW_OVER_REQUEST_TEXT = [
        General::NO  => '不可以',
        General::YES => '可以',
    ];

    const ALLOW_OVER_REQUEST = [
        'no'  => General::NO,
        'yes' => General::YES,
    ];

    public static function getTypeOptions()
    {
        return [
            'paid'   => __('translations.holiday_rule.type.paid'),
            'unpaid' => __('translations.holiday_rule.type.unpaid'),
        ];
    }

    public static function getSelfApplicableOptions()
    {
        return [
            'no'        => __('translations.general.no'),
            'yes'       => __('translations.general.yes'),
            'uncertain' => __('translations.holiday_rule.self_applicable.uncertain'),
        ];
    }

    public static function getApplicableGenderOptions()
    {
        return [
            'all'   => __('translations.holiday_rule.applicable.gender.all'),
            'male'  => __('translations.holiday_rule.applicable.gender.male'),
            'female' => __('translations.holiday_rule.applicable.gender.female'),
        ];
    }

    public static function getCalculationMethodOptions()
    {
        return [
            'seniority'     => __('translations.holiday_rule.calculation_method.seniority'),
            'fixed_annual'  => __('translations.holiday_rule.calculation_method.fixed_annual'),
            'one_time'      => __('translations.holiday_rule.calculation_method.one_time'),
            'unlimited'     => __('translations.holiday_rule.calculation_method.unlimited'),
            'continuous_sick_leave' => __('translations.holiday_rule.calculation_method.continuous_sick_leave'),
        ];
    }
}
