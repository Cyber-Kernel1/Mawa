<?php

namespace App\Enums;

enum DeletionBasis: string
{
    case NoticeConfirmed = 'notice_confirmed';
    case ManagerApprovedAfterAttempt = 'manager_approved_after_attempt';
    case WrongEntry = 'wrong_entry';

    public function label(): string
    {
        return match ($this) {
            self::NoticeConfirmed => 'تأكيد التبليغ',
            self::ManagerApprovedAfterAttempt => 'موافقة المدير بعد المحاولة',
            self::WrongEntry => 'تسجيل خاطئ',
        };
    }
}
