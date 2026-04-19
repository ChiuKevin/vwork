<?php

namespace App\Constants;

class SalaryAdjustment
{
    // Adjustment Type
    const ADJUSTMENT_ADD    = 1;
    const ADJUSTMENT_DEDUCT = 2;

    const ADJUSTMENT_TYPE_TEXT = [
        self::ADJUSTMENT_ADD    => 'add',
        self::ADJUSTMENT_DEDUCT => 'deduct',
    ];

    const ADJUSTMENT_TYPE = [
        'add'    => self::ADJUSTMENT_ADD,
        'deduct' => self::ADJUSTMENT_DEDUCT,
    ];

    // Adjustment Unit
    const UNIT_PERCENTAGE   = 0;
    const UNIT_FIXED_AMOUNT = 1;

    const UNIT_TEXT = [
        self::UNIT_PERCENTAGE   => 'percentage',
        self::UNIT_FIXED_AMOUNT => 'fixed_amount',
    ];

    const UNIT = [
        'percentage'   => self::UNIT_PERCENTAGE,
        'fixed_amount' => self::UNIT_FIXED_AMOUNT,
    ];
}
