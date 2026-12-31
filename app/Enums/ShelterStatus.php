<?php

namespace App\Enums;

enum ShelterStatus: string
{
    case Active = 'active';
    case Closing = 'closing';
    case Disabled = 'disabled';

    public function label(): string
    {
        return match ($this) {
            self::Active => 'نشط',
            self::Closing => 'قيد الإغلاق',
            self::Disabled => 'معطل',
        };
    }
}
