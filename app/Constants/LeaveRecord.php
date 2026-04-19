<?php

namespace App\Constants;

class LeaveRecord
{
    const STATUS_UNAPPROVED = 0;
    const STATUS_APPROVED = 1;
    const STATUS_CANCELED = 2;

    const STATUS_TEXT = [
        self::STATUS_UNAPPROVED => 'unapproved',
        self::STATUS_APPROVED   => 'approved',
        self::STATUS_CANCELED   => 'canceled',
    ];

    const STATUS = [
        'unapproved' => self::STATUS_UNAPPROVED,
        'approved'   => self::STATUS_APPROVED,
        'canceled'   => self::STATUS_CANCELED
    ];

    const TYPE_ANNUAL_LEAVE    = 1;
    const TYPE_SICK_LEAVE      = 2;
    const TYPE_PERSONAL_LEAVE  = 3;
    const TYPE_MATERNITY_LEAVE = 4;
    const TYPE_PRENATAL_LEAVE  = 5;

    const TYPE_TEXT = [
        self::TYPE_ANNUAL_LEAVE    => 'annual_leave',
        self::TYPE_SICK_LEAVE      => 'sick_leave',
        self::TYPE_PERSONAL_LEAVE  => 'personal_leave',
        self::TYPE_MATERNITY_LEAVE => 'maternity_leave',
        self::TYPE_PRENATAL_LEAVE  => 'prenatal_leave',
    ];

    const TYPE = [
        'annual_leave'    => self::TYPE_ANNUAL_LEAVE,
        'sick_leave'      => self::TYPE_SICK_LEAVE,
        'personal_leave'  => self::TYPE_PERSONAL_LEAVE,
        'maternity_leave' => self::TYPE_MATERNITY_LEAVE,
        'prenatal_leave'  => self::TYPE_PRENATAL_LEAVE,
    ];

    public static function getTypeOptions()
    {
        return [
            'paid'   => __('translations.leave_record.type.paid'),
            'unpaid' => __('translations.leave_record.type.unpaid'),
        ];
    }
}
