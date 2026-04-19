<?php

namespace App\Constants;

class Shop
{
    // status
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

    // is_primary
    const IS_PRIMARY_NO     = General::NO;
    const IS_PRIMARY_YES    = General::YES;

    const IS_PRIMARY = [
        'no'  => self::IS_PRIMARY_NO,
        'yes' => self::IS_PRIMARY_YES,
    ];

    const IS_PRIMARY_TEXT = [
        self::IS_PRIMARY_NO  => 'no',
        self::IS_PRIMARY_YES => 'yes',
    ];
}
