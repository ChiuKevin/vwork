<?php

namespace App\Constants;

class CheckinPoint
{
    // Status
    const STATUS_TEXT = [
        General::DISABLED => 'disabled',
        General::ENABLED  => 'enabled',
    ];

    const STATUS = [
        'disabled' => General::DISABLED,
        'enabled'  => General::ENABLED,
    ];

    // Checkin Types
    const TYPE_BLUETOOTH = 'bluetooth';
    const TYPE_QRCODE    = 'qrcode';
    const TYPE_GPS       = 'gps';

    const TYPE_TEXT = [
        self::TYPE_BLUETOOTH => 'bluetooth',
        self::TYPE_QRCODE    => 'qrcode',
        self::TYPE_GPS       => 'gps',
    ];

    const TYPE = [
        'bluetooth' => self::TYPE_BLUETOOTH,
        'qrcode'    => self::TYPE_QRCODE,
        'gps'       => self::TYPE_GPS,
    ];

    public static function getCheckinPointTypeOptions()
    {
        return [
            'bluetooth' => __('translations.checkin_point.type.bluetooth'),
            'qrcode'    => __('translations.checkin_point.type.qrcode'),
            'gps'       => __('translations.checkin_point.type.gps'),
        ];
    }
}
