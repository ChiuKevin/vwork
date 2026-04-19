<?php

namespace App\Constants;

class EmployeeSelection
{

    const TYPE_LANGUAGE = 0;
    const TYPE_SKILL    = 1;

    const TYPE_TEXT = [
        self::TYPE_LANGUAGE => 'language',
        self::TYPE_SKILL    => 'skill',
    ];

    const LANGUAGE_CANTONESE = 'cantonese';
    const LANGUAGE_ENGLISH   = 'english';
    const LANGUAGE_MANDARIN  = 'mandarin';
    const LANGUAGE_OTHER     = 'other';

    const LANGUAGE_ARRAY = [
        self::LANGUAGE_CANTONESE => self::LANGUAGE_CANTONESE,
        self::LANGUAGE_ENGLISH   => self::LANGUAGE_ENGLISH,
        self::LANGUAGE_MANDARIN  => self::LANGUAGE_MANDARIN,
        self::LANGUAGE_OTHER     => self::LANGUAGE_OTHER,
    ];

    public static function getLanguageOptions()
    {
        return [
            'cantonese' => __('translations.employee_selections.language.cantonese'),
            'english'   => __('translations.employee_selections.language.english'),
            'mandarin'  => __('translations.employee_selections.language.mandarin'),
            'other'     => __('translations.employee_selections.language.other'),
        ];
    }
}
