<?php

namespace App\Enums;

enum ActivityStatus: string
{
    case Scheduled = 'scheduled';
    case Done = 'done';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Scheduled => 'مجدول',
            self::Done => 'منفّذ',
            self::Cancelled => 'ملغى',
        };
    }
}
