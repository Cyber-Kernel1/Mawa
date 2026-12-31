<?php

namespace App\Enums;

enum ContributionSource: string
{
    case Organization = 'organization';
    case External = 'external';

    public function label(): string
    {
        return match ($this) {
            self::Organization => 'جهة داعمة',
            self::External => 'استلام خارجي',
        };
    }
}
