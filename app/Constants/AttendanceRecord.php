<?php

namespace App\Constants;

class AttendanceRecord
{
    const TYPE_OVERTIME = 0;
    const TYPE_MAKE_UP  = 1;

    const TYPE_TEXT = [
        self::TYPE_OVERTIME => 'overtime',
        self::TYPE_MAKE_UP  => 'make_up',
    ];

    const TYPE = [
        'overtime' => self::TYPE_OVERTIME,
        'make_up'  => self::TYPE_MAKE_UP,
    ];

    // Checkin Type
    const CHECKIN_TYPE_BLUETOOTH = 0;
    const CHECKIN_TYPE_QRCODE    = 1;
    const CHECKIN_TYPE_GPS       = 2;
    const CHECKIN_TYPE_MANUAL    = 3;

    const CHECKIN_TYPE_TEXT = [
        self::CHECKIN_TYPE_BLUETOOTH => 'bluetooth',
        self::CHECKIN_TYPE_QRCODE    => 'qrcode',
        self::CHECKIN_TYPE_GPS       => 'gps',
        self::CHECKIN_TYPE_MANUAL    => 'manual',
    ];

    const CHECKIN_TYPE = [
        'bluetooth' => self::CHECKIN_TYPE_BLUETOOTH,
        'qrcode'    => self::CHECKIN_TYPE_QRCODE,
        'gps'       => self::CHECKIN_TYPE_GPS,
        'manual'    => self::CHECKIN_TYPE_MANUAL,
    ];

    // Manual Checkin Reason
    const MANUAL_CHECKIN_REASON_DEVICE_ISSUE   = 0;
    const MANUAL_CHECKIN_REASON_WEAK_SIGNAL    = 1;
    const MANUAL_CHECKIN_REASON_FORGOT_CHECKIN = 2;
    const MANUAL_CHECKIN_REASON_WITHOUT_MOBILE = 3;
    const MANUAL_CHECKIN_REASON_TRAFFIC        = 4;
    const MANUAL_CHECKIN_REASON_BODY_WEAK      = 5;
    const MANUAL_CHECKIN_REASON_UNEXPECTED     = 6;
    const MANUAL_CHECKIN_REASON_OTHERS         = 7;


    const MANUAL_CHECKIN_REASON_TEXT = [
        self::MANUAL_CHECKIN_REASON_DEVICE_ISSUE   => 'device_issue',
        self::MANUAL_CHECKIN_REASON_WEAK_SIGNAL    => 'weak_signal',
        self::MANUAL_CHECKIN_REASON_FORGOT_CHECKIN => 'forgot_checkin',
        self::MANUAL_CHECKIN_REASON_WITHOUT_MOBILE => 'without_mobile',
        self::MANUAL_CHECKIN_REASON_TRAFFIC        => 'traffic',
        self::MANUAL_CHECKIN_REASON_BODY_WEAK      => 'body_weak',
        self::MANUAL_CHECKIN_REASON_UNEXPECTED     => 'unexpected',
        self::MANUAL_CHECKIN_REASON_OTHERS         => 'others',
    ];

    const MANUAL_CHECKIN_REASON = [
        'device_issue'   => self::MANUAL_CHECKIN_REASON_DEVICE_ISSUE,
        'weak_signal'    => self::MANUAL_CHECKIN_REASON_WEAK_SIGNAL,
        'forgot_checkin' => self::MANUAL_CHECKIN_REASON_FORGOT_CHECKIN,
        'without_mobile' => self::MANUAL_CHECKIN_REASON_WITHOUT_MOBILE,
        'traffic'        => self::MANUAL_CHECKIN_REASON_TRAFFIC,
        'body_weak'      => self::MANUAL_CHECKIN_REASON_BODY_WEAK,
        'unexpected'     => self::MANUAL_CHECKIN_REASON_UNEXPECTED,
        'others'         => self::MANUAL_CHECKIN_REASON_OTHERS,

    ];

    // Clock type
    const CLOCK_TYPE_IN  = 0;
    const CLOCK_TYPE_OUT = 1;

    const CLOCK_TYPE_TEXT = [
        self::CLOCK_TYPE_IN  => 'clock_in',
        self::CLOCK_TYPE_OUT => 'clock_out'
    ];

    const CLOCK_TYPE = [
        'clock_in'  => self::CLOCK_TYPE_IN,
        'clock_out' => self::CLOCK_TYPE_OUT
    ];


    // Filter status
    const FILTER_STATUS_ON_TIME     = 0;
    const FILTER_STATUS_LATER       = 1;
    const FILTER_STATUS_LEAVE_EARLY = 2;
    const FILTER_STATUS_OVERTIME    = 3;
    const FILTER_STATUS_MAKE_UP     = 4;
    const FILTER_STATUS_ABSENTEEISM = 5;

    const FILTER_STATUS_TEXT = [
        self::FILTER_STATUS_ON_TIME     => 'on_time',
        self::FILTER_STATUS_LATER       => 'later',
        self::FILTER_STATUS_LEAVE_EARLY => 'leave_early',
        self::FILTER_STATUS_OVERTIME    => 'overtime',
        self::FILTER_STATUS_MAKE_UP     => 'make_up',
        self::FILTER_STATUS_ABSENTEEISM => 'absenteeism'
    ];

    const FILTER_STATUS = [
        'on_time'     => self::FILTER_STATUS_ON_TIME,
        'later'       => self::FILTER_STATUS_LATER,
        'leave_early' => self::FILTER_STATUS_LEAVE_EARLY,
        'overtime'    => self::FILTER_STATUS_OVERTIME,
        'make_up'     => self::FILTER_STATUS_MAKE_UP,
        'absenteeism' => self::FILTER_STATUS_ABSENTEEISM
    ];

    public static function getTypeOptions()
    {
        return [
            'overtime' => __('translations.attendance_record.type.overtime'),
            'make_up'  => __('translations.attendance_record.type.make_up'),
        ];
    }

    public static function getCheckinTypeOptions()
    {
        return [
            'bluetooth' => __('translations.attendance_record.checkin_type.bluetooth'),
            'qrcode'    => __('translations.attendance_record.checkin_type.qrcode'),
            'gps'       => __('translations.attendance_record.checkin_type.gps'),
            'manual'    => __('translations.attendance_record.checkin_type.manual'),
        ];
    }

    public static function getManualCheckinReasonOptions()
    {
        return [
            'device_issue'   => __('translations.attendance_record.manual_checkin_reason.device_issue'),
            'weak_signal'    => __('translations.attendance_record.manual_checkin_reason.weak_signal'),
            'forgot_checkin' => __('translations.attendance_record.manual_checkin_reason.forgot_checkin'),
            'without_mobile' => __('translations.attendance_record.manual_checkin_reason.without_mobile'),
            'traffic'        => __('translations.attendance_record.manual_checkin_reason.traffic'),
            'body_weak'      => __('translations.attendance_record.manual_checkin_reason.body_weak'),
            'unexpected'     => __('translations.attendance_record.manual_checkin_reason.unexpected'),
            'others'         => __('translations.attendance_record.manual_checkin_reason.others'),
        ];
    }

    public static function getManualClockTypeOptions()
    {
        return [
            'clock_in'  => __('translations.attendance_record.manual_clock_type.clock_in'),
            'clock_out' => __('translations.attendance_record.manual_clock_type.clock_out')
        ];
    }

    public static function getFilterStatusOptions()
    {
        return [
            'on_time'     => __('translations.attendance_record.filter_status.on_time'),
            'later'       => __('translations.attendance_record.filter_status.later'),
            'leave_early' => __('translations.attendance_record.filter_status.leave_early'),
            'overtime'    => __('translations.attendance_record.filter_status.overtime'),
            'make_up'     => __('translations.attendance_record.filter_status.make_up'),
            'absenteeism' => __('translations.attendance_record.filter_status.absenteeism'),
        ];
    }
}
