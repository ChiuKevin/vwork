<?php

namespace App\Constants;

class BankInfo
{
    const TYPE_COMPANY  = 0;
    const TYPE_EMPLOYER = 1;
    const TYPE_EMPLOYEE = 2;

    const TYPE = [
        'company'  => self::TYPE_COMPANY,
        'employer' => self::TYPE_EMPLOYER,
        'employee' => self::TYPE_EMPLOYEE,
    ];

    const TYPE_TEXT = [
        self::TYPE_COMPANY  => 'company',
        self::TYPE_EMPLOYER => 'employer',
        self::TYPE_EMPLOYEE => 'employee',
    ];

    const BANK_CODE_HNCB = 'HNCB';
    const BANK_CODE_HSBC = 'HSBC';
    const BANK_CODE_CITI = 'CITI';
    const BANK_CODE_TBBK = 'TBBK';
    const BANK_CODE_ESUN = 'ESUN';
    const BANK_CODE_TCB  = 'TCB';

    const BANK_CODE = [
        'HNCB' => [
            'name' => 'HNCB',
            'code' => self::BANK_CODE_HNCB,
        ],
        'HSBC' => [
            'name' => 'HSBC',
            'code' => self::BANK_CODE_HSBC,
        ],
        'CITI' => [
            'name' => 'CITI',
            'code' => self::BANK_CODE_CITI,
        ],
        'TBBK' => [
            'name' => 'TBBK',
            'code' => self::BANK_CODE_TBBK,
        ],
        'ESUN' => [
            'name' => 'ESUN',
            'code' => self::BANK_CODE_ESUN,
        ],
        'TCB'  => [
            'name' => 'TCB',
            'code' => self::BANK_CODE_TCB,
        ],
    ];

    const BANK_CODE_TEXT = [
        self::BANK_CODE_HNCB => 'HNCB',
        self::BANK_CODE_HSBC => 'HSBC',
        self::BANK_CODE_CITI => 'CITI',
        self::BANK_CODE_TBBK => 'TBBK',
        self::BANK_CODE_ESUN => 'ESUN',
        self::BANK_CODE_TCB  => 'TCB',
    ];

    public static function getBankCodeOptions()
    {
        return [
            'HNCB' => __('translations.bank_info.bank_code.HNCB'),
            'HSBC' => __('translations.bank_info.bank_code.HSBC'),
            'CITI' => __('translations.bank_info.bank_code.CITI'),
            'TBBK' => __('translations.bank_info.bank_code.TBBK'),
            'ESUN' => __('translations.bank_info.bank_code.ESUN'),
            'TCB'  => __('translations.bank_info.bank_code.TCB'),
        ];
    }
}

