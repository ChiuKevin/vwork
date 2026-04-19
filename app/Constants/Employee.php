<?php

namespace App\Constants;

class Employee
{
    const STATUS_INACTIVE = General::INACTIVE;
    const STATUS_ACTIVE   = General::ACTIVE;

    const STATUS = [
        'inactive' => self::STATUS_INACTIVE,
        'active'   => self::STATUS_ACTIVE,
    ];

    const STATUS_TEXT = [
        self::STATUS_INACTIVE => 'inactive',
        self::STATUS_ACTIVE   => 'active',
    ];

    const TYPE_EMPLOYEE = 0;
    const TYPE_EMPLOYER = 1;

    const TYPE = [
        'employee' => self::TYPE_EMPLOYEE,
        'employer' => self::TYPE_EMPLOYER,

    ];

    const TYPE_TEXT = [
        self::TYPE_EMPLOYEE => 'employee',
        self::TYPE_EMPLOYER => 'employer',
    ];

    const GENDER_FEMALE = 0;
    const GENDER_MALE   = 1;

    const GENDER = [
        'female' => self::GENDER_FEMALE,
        'male'   => self::GENDER_MALE
    ];

    const GENDER_TEXT = [
        self::GENDER_FEMALE => 'female',
        self::GENDER_MALE   => 'male'
    ];

    const SALUTATION_MR   = 0;
    const SALUTATION_MRS  = 1;
    const SALUTATION_MS   = 2;
    const SALUTATION_MISS = 3;

    const SALUTATION = [
        'mr'   => self::SALUTATION_MR,
        'mrs'  => self::SALUTATION_MRS,
        'ms'   => self::SALUTATION_MS,
        'miss' => self::SALUTATION_MISS,
    ];

    const SALUTATION_TEXT = [
        self::SALUTATION_MR   => 'mr',
        self::SALUTATION_MRS  => 'mrs',
        self::SALUTATION_MS   => 'ms',
        self::SALUTATION_MISS => 'miss',
    ];

    // Birth Place
    const BIRTH_PLACE_HONGKONG = 0;
    const BIRTH_PLACE_CHINA    = 1;
    const BIRTH_PLACE_TAIWAN   = 2;
    const BIRTH_PLACE_OTHER    = 3;

    const BIRTH_PLACE = [
        'hongkong' => self::BIRTH_PLACE_HONGKONG,
        'china'    => self::BIRTH_PLACE_CHINA,
        'taiwan'   => self::BIRTH_PLACE_TAIWAN,
        'other'    => self::BIRTH_PLACE_OTHER,
    ];

    const BIRTH_PLACE_TEXT = [
        self::BIRTH_PLACE_HONGKONG => 'hongkong',
        self::BIRTH_PLACE_CHINA    => 'china',
        self::BIRTH_PLACE_TAIWAN   => 'taiwan',
        self::BIRTH_PLACE_OTHER    => 'other',
    ];

    // Identity
    const IDENTITY_HK_IDENTITY = 0;
    const IDENTITY_PASSPORT    = 1;

    const IDENTITY = [
        'hk_identity' => self::IDENTITY_HK_IDENTITY,
        'passport'    => self::IDENTITY_PASSPORT,
    ];

    const IDENTITY_TEXT = [
        self::IDENTITY_HK_IDENTITY => 'hk_identity',
        self::IDENTITY_PASSPORT    => 'passport',
    ];

    // Marital Status
    const MARITAL_STATUS_SINGLE   = 0;
    const MARITAL_STATUS_MARRIED  = 1;
    const MARITAL_STATUS_DIVORCED = 2;
    const MARITAL_STATUS_WIDOWED  = 3;

    const MARITAL_STATUS = [
        'single'   => self::MARITAL_STATUS_SINGLE,
        'married'  => self::MARITAL_STATUS_MARRIED,
        'divorced' => self::MARITAL_STATUS_DIVORCED,
        'widowed'  => self::MARITAL_STATUS_WIDOWED,
    ];

    const MARITAL_STATUS_TEXT = [
        self::MARITAL_STATUS_SINGLE   => 'single',
        self::MARITAL_STATUS_MARRIED  => 'married',
        self::MARITAL_STATUS_DIVORCED => 'divorced',
        self::MARITAL_STATUS_WIDOWED  => 'widowed',
    ];

    public static function getGenderOptions()
    {
        return [
            'female' => __('translations.employee.gender.female'),
            'male'   => __('translations.employee.gender.male'),
        ];
    }

    public static function getSalutationOptions()
    {
        return [
            'mr'   => __('translations.employee.salutation.mr'),
            'mrs'  => __('translations.employee.salutation.mrs'),
            'ms'   => __('translations.employee.salutation.ms'),
            'miss' => __('translations.employee.salutation.miss'),
        ];
    }

    public static function getBirthPlaceOptions()
    {
        return [
            'hongkong' => __('translations.employee.birth_place.hongkong'),
            'china'    => __('translations.employee.birth_place.china'),
            'taiwan'   => __('translations.employee.birth_place.taiwan'),
            'other'    => __('translations.employee.birth_place.other'),
        ];
    }

    public static function getMaritalStatusOptions()
    {
        return [
            'single'   => __('translations.employee.marital_status.single'),
            'married'  => __('translations.employee.marital_status.married'),
            'divorced' => __('translations.employee.marital_status.divorced'),
            'widowed'  => __('translations.employee.marital_status.widowed'),
        ];
    }

    public static function getIdentityOptions()
    {
        return [
            'hk_identity' => __('translations.employee.identity.hk_identity'),
            'passport'    => __('translations.employee.identity.passport'),
        ];
    }
}

