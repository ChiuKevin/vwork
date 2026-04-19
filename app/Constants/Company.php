<?php

namespace App\Constants;

class Company
{
    const COMPANY_STATUS_INACTIVE = 0;
    const COMPANY_STATUS_ACTIVE   = 1;
    const COMPANY_STATUS_PENDING  = 2;

    const STATUS = [
        'inactive' => self::COMPANY_STATUS_INACTIVE,
        'active'   => self::COMPANY_STATUS_ACTIVE,
        'pending'  => self::COMPANY_STATUS_PENDING,
    ];

    const STATUS_TEXT = [
        self::COMPANY_STATUS_INACTIVE => 'inactive',
        self::COMPANY_STATUS_ACTIVE => 'active',
        self::COMPANY_STATUS_PENDING => 'pending',
    ];
}