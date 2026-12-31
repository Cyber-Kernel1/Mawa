<?php

namespace App\Enums;

enum TransferStatus: string
{
    case Pending = 'pending';
    case Escalated = 'escalated';
    case Accepted = 'accepted';
    case Rejected = 'rejected';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'معلّق',
            self::Escalated => 'مُصعَّد',
            self::Accepted => 'مقبول',
            self::Rejected => 'مرفوض',
            self::Closed => 'مغلق',
        };
    }
}
