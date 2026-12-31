<?php

namespace App\Enums;

enum TransferScope: string
{
    case Full = 'full';
    case Partial = 'partial';

    public function label(): string
    {
        return match ($this) {
            self::Full => 'نقل كامل',
            self::Partial => 'نقل جزئي',
        };
    }
}
