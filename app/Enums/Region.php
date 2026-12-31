<?php

namespace App\Enums;

enum Region: string
{
    case NorthGaza = 'north_gaza';
    case Gaza = 'gaza';
    case DeirAlBalah = 'deir_al_balah';
    case KhanYounis = 'khan_younis';
    case Rafah = 'rafah';

    public function label(): string
    {
        return match ($this) {
            self::NorthGaza => 'شمال غزة',
            self::Gaza => 'غزة',
            self::DeirAlBalah => 'دير البلح',
            self::KhanYounis => 'خان يونس',
            self::Rafah => 'رفح',
        };
    }
}
