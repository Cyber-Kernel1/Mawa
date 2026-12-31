<?php

namespace App\Enums;

enum ResidenceStatus: string
{
    case Active = 'active';
    case Departed = 'departed';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'مقيمة',
            self::Departed => 'غادرت',
        };
    }
}
