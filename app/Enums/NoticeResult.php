<?php

namespace App\Enums;

enum NoticeResult: string
{
    case Confirmed = 'confirmed';
    case Objection = 'objection';
    case NoAnswer = 'no_answer';

    public function label(): string
    {
        return match ($this) {
            self::Confirmed => 'تأكيد',
            self::Objection => 'اعتراض',
            self::NoAnswer => 'لا رد',
        };
    }
}
