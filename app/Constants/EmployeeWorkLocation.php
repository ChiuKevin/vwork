<?php

namespace App\Constants;

class EmployeeWorkLocation
{
    const WORK_LOCATION_IS_PRIMARY_NO  = 0;
    const WORK_LOCATION_IS_PRIMARY_YES = 1;

    // 是否為主要工作地點
    const IS_PRIMARY      = [
        'no' => self::WORK_LOCATION_IS_PRIMARY_NO,
        'yes' => self::WORK_LOCATION_IS_PRIMARY_YES,
    ];

    const IS_PRIMARY_TEXT = [
        self::WORK_LOCATION_IS_PRIMARY_NO  => 'no',
        self::WORK_LOCATION_IS_PRIMARY_YES => 'yes',
    ];
}