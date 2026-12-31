<?php

namespace App\Enums;

enum FamilyRelation: string
{
    case Head = 'head';
    case Spouse = 'spouse';
    case Son = 'son';
    case Daughter = 'daughter';
    case Father = 'father';
    case Mother = 'mother';
    case Sibling = 'sibling';
    case Other = 'other';

    public function label(): string
    {
        return match ($this) {
            self::Head => 'رب الأسرة',
            self::Spouse => 'زوج/زوجة',
            self::Son => 'ابن',
            self::Daughter => 'ابنة',
            self::Father => 'أب',
            self::Mother => 'أم',
            self::Sibling => 'أخ/أخت',
            self::Other => 'أخرى',
        };
    }
}
