<?php

namespace App\Enums;

enum DeletionScope: string
{
    case Family = 'family';
    case Members = 'members';

    public function label(): string
    {
        return match ($this) {
            self::Family => 'الأسرة كاملة',
            self::Members => 'أفراد محددون',
        };
    }
}
