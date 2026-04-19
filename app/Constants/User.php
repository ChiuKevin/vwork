<?php

namespace App\Constants;

class User
{
    //status
    const STATUS = [
        'inactive' => General::INACTIVE,
        'active'   => General::ACTIVE,
    ];

    const STATUS_TEXT = [
        General::INACTIVE => 'inactive',
        General::ACTIVE   => 'active',
    ];

    //is_primary 是否為總店（0:否，1:是）
    const IS_PRIMARY = [
        'no'  => General::NO,
        'yes' => General::YES,
    ];

    const IS_PRIMARY_TEXT = [
        General::NO  => 'no',
        General::YES => 'yes',
    ];
}