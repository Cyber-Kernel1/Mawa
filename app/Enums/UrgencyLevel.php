<?php

namespace App\Enums;

enum UrgencyLevel: string
{
    case Urgent = 'urgent';
    case High = 'high';
    case Normal = 'normal';

    public function label(): string
    {
        return match ($this) {
            self::Urgent => 'عاجل',
            self::High => 'مرتفع',
            self::Normal => 'عادي',
        };
    }
}
