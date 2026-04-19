<?php

namespace App\Constants;

class SalaryRule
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

    // Assign by Grade
    const ASSIGN_BY_GRADE_TEXT = [
        General::NO  => 'no',
        General::YES => 'yes',
    ];

    const ASSIGN_BY_GRADE = [
        'no'  => General::NO,
        'yes' => General::YES,
    ];
}
