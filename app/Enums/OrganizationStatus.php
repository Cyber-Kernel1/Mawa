<?php

namespace App\Enums;

enum OrganizationStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Suspended = 'suspended';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'قيد الاعتماد',
            self::Approved => 'معتمدة',
            self::Suspended => 'موقوفة',
        };
    }
}
