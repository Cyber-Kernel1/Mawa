<?php

namespace App\Enums;

enum RequestStatus: string
{
    case New = 'new';
    case InProgress = 'in_progress';
    case Received = 'received';
    case PartiallyClosed = 'partially_closed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::New => 'جديد',
            self::InProgress => 'قيد التلبية',
            self::Received => 'تم الاستلام',
            self::PartiallyClosed => 'مغلق جزئياً',
            self::Cancelled => 'ملغى',
        };
    }
}
