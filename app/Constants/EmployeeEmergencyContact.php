<?php

namespace App\Constants;

class EmployeeEmergencyContact
{
    const RELATIONSHIP_PARENT   = 1;
    const RELATIONSHIP_SPOUSE   = 0;
    const RELATIONSHIP_CHILD    = 2;
    const RELATIONSHIP_SIBLING  = 3;
    const RELATIONSHIP_RELATIVE = 4;
    const RELATIONSHIP_FRIEND   = 5;
    const RELATIONSHIP_OTHER    = 6;

    const RELATIONSHIP_TEXT = [
        self::RELATIONSHIP_SPOUSE   => 'spouse',
        self::RELATIONSHIP_PARENT   => 'parent',
        self::RELATIONSHIP_CHILD    => 'child',
        self::RELATIONSHIP_SIBLING  => 'sibling',
        self::RELATIONSHIP_RELATIVE => 'relative',
        self::RELATIONSHIP_FRIEND   => 'friend',
        self::RELATIONSHIP_OTHER    => 'other',
    ];
    const RELATIONSHIP      = [
        'spouse'   => self::RELATIONSHIP_SPOUSE,
        'parent'   => self::RELATIONSHIP_PARENT,
        'child'    => self::RELATIONSHIP_CHILD,
        'sibling'  => self::RELATIONSHIP_SIBLING,
        'relative' => self::RELATIONSHIP_RELATIVE,
        'friend'   => self::RELATIONSHIP_FRIEND,
        'other'    => self::RELATIONSHIP_OTHER,
    ];

    public static function getRelationshipOptions()
    {
        return [
            'spouse'   => __('translations.employee_emergency_contact.relationship.spouse'),
            'parent'   => __('translations.employee_emergency_contact.relationship.parent'),
            'child'    => __('translations.employee_emergency_contact.relationship.child'),
            'sibling'  => __('translations.employee_emergency_contact.relationship.sibling'),
            'relative' => __('translations.employee_emergency_contact.relationship.relative'),
            'friend'   => __('translations.employee_emergency_contact.relationship.friend'),
            'other'    => __('translations.employee_emergency_contact.relationship.other'),
        ];
    }
}