<?php

namespace App\Enums;

enum ContributionStatus: string
{
    case InProgress = 'in_progress';
    case OnTheWay = 'on_the_way';
    case PartiallyReceived = 'partially_received';
    case Received = 'received';
    case Released = 'released';
    case Withdrawn = 'withdrawn';

    public function label(): string
    {
        return match ($this) {
            self::InProgress => 'قيد التلبية',
            self::OnTheWay => 'بالطريق',
            self::PartiallyReceived => 'مستلمة جزئياً',
            self::Received => 'مستلمة',
            self::Released => 'محرّرة',
            self::Withdrawn => 'مسحوبة',
        };
    }
}
