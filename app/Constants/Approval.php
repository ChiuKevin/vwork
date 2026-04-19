<?php

namespace App\Constants;

class Approval
{
    // Type
    const TYPE_SHIFT      = 0;
    const TYPE_SALARY     = 1;
    const TYPE_LEAVE      = 2;
    const TYPE_ATTENDANCE = 3;
    const TYPE_EXPENSE    = 4;

    const TYPE = [
        'shift'      => self::TYPE_SHIFT,
        'salary'     => self::TYPE_SALARY,
        'leave'      => self::TYPE_LEAVE,
        'attendance' => self::TYPE_ATTENDANCE,
        'expense'    => self::TYPE_EXPENSE,
    ];

    const TYPE_TEXT = [
        self::TYPE_SHIFT      => 'shift',
        self::TYPE_SALARY     => 'salary',
        self::TYPE_LEAVE      => 'leave',
        self::TYPE_ATTENDANCE => 'attendance',
        self::TYPE_EXPENSE    => 'expense',
    ];

    // Status
    const STATUS_PENDING        = 0;
    const STATUS_APPROVED       = 1;
    const STATUS_REJECTED       = 2;
    const STATUS_CLOSED         = 3;
    const STATUS_AWAITING_REPLY = 4;

    const STATUS = [
        'pending'         => self::STATUS_PENDING,
        'approved'        => self::STATUS_APPROVED,
        'rejected'        => self::STATUS_REJECTED,
        'closed'          => self::STATUS_CLOSED,
        'awaiting_reply'  => self::STATUS_AWAITING_REPLY,
    ];

    const STATUS_TEXT = [
        self::STATUS_PENDING        => 'pending',
        self::STATUS_APPROVED       => 'approved',
        self::STATUS_REJECTED       => 'rejected',
        self::STATUS_CLOSED         => 'closed',
        self::STATUS_AWAITING_REPLY => 'awaiting_reply',
    ];

    public static function getApprovalStatusOptions()
    {
        return [
            'pending'         => __('translations.approval.status.pending'),
            'approved'        => __('translations.approval.status.approved'),
            'rejected'        => __('translations.approval.status.rejected'),
            'closed'          => __('translations.approval.status.closed'),
            'awaiting_reply'  => __('translations.approval.status.awaiting_reply'),
        ];
    }
}
