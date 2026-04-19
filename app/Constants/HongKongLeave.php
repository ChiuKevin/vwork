<?php

namespace App\Constants;

class HongKongLeave
{
    const REASON_TO_ORIGIN  = 0;
    const REASON_SECONDMENT = 1;
    const REASON_EMIGRATION = 2;
    const REASON_OTHERS     = 3;

    const REASON_TEXT = [
        self::REASON_TO_ORIGIN  => 'to_origin',
        self::REASON_SECONDMENT => 'secondment',
        self::REASON_EMIGRATION => 'emigration',
        self::REASON_OTHERS     => 'others',
    ];

    const REASON = [
        'to_origin'  => self::REASON_TO_ORIGIN,
        'secondment' => self::REASON_SECONDMENT,
        'emigration' => self::REASON_EMIGRATION,
        'others'     => self::REASON_OTHERS
    ];

    public static function getReasonOptions()
    {
        return [
            'to_origin'  => __('translations.hong_kong_leave.reason.to_origin'),
            'secondment' => __('translations.hong_kong_leave.reason.secondment'),
            'emigration' => __('translations.hong_kong_leave.reason.emigration'),
            'others'     => __('translations.hong_kong_leave.reason.others'),
        ];
    }
}
