<?php

namespace App\Enums;

enum HealthFollowupStatus: string
{
    case None = 'none';
    case Pending = 'pending';
    case Followed = 'followed';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::None => 'بدون متابعة',
            self::Pending => 'بانتظار المتابعة',
            self::Followed => 'قيد المتابعة',
            self::Closed => 'مغلقة',
        };
    }
}
