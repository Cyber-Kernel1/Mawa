<?php

namespace App\Enums;

enum TeamType: string
{
    case Management = 'management';
    case Protection = 'protection';
    case MentalHealth = 'mental_health';
    case Cleaning = 'cleaning';
    case Activities = 'activities';

    public function label(): string
    {
        return match ($this) {
            self::Management => 'إدارة',
            self::Protection => 'حماية',
            self::MentalHealth => 'صحة نفسية',
            self::Cleaning => 'نظافة',
            self::Activities => 'أنشطة',
        };
    }
}
