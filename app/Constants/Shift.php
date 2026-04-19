<?php

namespace App\Constants;

class Shift
{
    // Status
    const STATUS_SCHEDULED  = 0;
    const STATUS_CANCELLED  = 1;
    const STATUS_UPDATED    = 2;

    const IS_DRAFT_YES      = 'yes';
    const IS_DRAFT_NO       = 'no';

    const STATUS_TEXT = [
        self::STATUS_SCHEDULED => 'scheduled',
        self::STATUS_CANCELLED => 'cancelled',
        self::STATUS_UPDATED   => 'updated',
    ];

    const STATUS = [
        'scheduled' => self::STATUS_SCHEDULED,
        'cancelled' => self::STATUS_CANCELLED,
        'updated'   => self::STATUS_UPDATED,
    ];

    public static function getStatusOptions()
    {
        return [
            'scheduled' => __('translations.shift.status.scheduled'),
            'cancelled' => __('translations.shift.status.cancelled'),
            'updated'   => __('translations.shift.status.updated'),
        ];
    }
}
