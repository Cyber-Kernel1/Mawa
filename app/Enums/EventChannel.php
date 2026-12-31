<?php

namespace App\Enums;

enum EventChannel: string
{
    case Sms = 'sms';
    case PhoneCall = 'phone_call';
    case InPerson = 'in_person';

    public function label(): string
    {
        return match ($this) {
            self::Sms => 'رسالة SMS',
            self::PhoneCall => 'مكالمة هاتفية',
            self::InPerson => 'حضوري',
        };
    }
}
