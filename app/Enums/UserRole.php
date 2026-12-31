<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case ShelterManager = 'shelter_manager';
    case DataEntry = 'data_entry';
    case Organization = 'organization';
    case TeamLeader = 'team_leader';
    case Guard = 'guard';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'أدمن',
            self::ShelterManager => 'مدير مركز',
            self::DataEntry => 'مدخل بيانات',
            self::Organization => 'جهة داعمة',
            self::TeamLeader => 'رئيس فريق',
            self::Guard => 'حارس',
        };
    }
}
