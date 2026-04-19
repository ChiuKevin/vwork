<?php

namespace App\Constants;

class Department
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

    // is_independent
    const IS_INDEPENDENT_NO  = General::NO;
    const IS_INDEPENDENT_YES = General::YES;

    const IS_INDEPENDENT = [
        'no'  => self::IS_INDEPENDENT_NO,
        'yes' => self::IS_INDEPENDENT_YES,
    ];

    const IS_INDEPENDENT_TEXT = [
        self::IS_INDEPENDENT_NO  => 'no',
        self::IS_INDEPENDENT_YES => 'yes',
    ];
}
