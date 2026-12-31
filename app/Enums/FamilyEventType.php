<?php

namespace App\Enums;

enum FamilyEventType: string
{
    case Registered = 'registered';
    case DepartureRecorded = 'departure_recorded';
    case NoticeSent = 'notice_sent';
    case NoticeResult = 'notice_result';
    case ObjectionRaised = 'objection_raised';
    case ObjectionResolved = 'objection_resolved';
    case TransferRequested = 'transfer_requested';
    case TransferEscalated = 'transfer_escalated';
    case TransferAccepted = 'transfer_accepted';
    case TransferRejected = 'transfer_rejected';
    case TransferClosed = 'transfer_closed';
    case LogicalDeleted = 'logical_deleted';
    case Restored = 'restored';
    case FinalDeleted = 'final_deleted';

    public function label(): string
    {
        return match ($this) {
            self::Registered => 'تسجيل',
            self::DepartureRecorded => 'تسجيل مغادرة',
            self::NoticeSent => 'إرسال تبليغ',
            self::NoticeResult => 'نتيجة التبليغ',
            self::ObjectionRaised => 'اعتراض',
            self::ObjectionResolved => 'حسم الاعتراض',
            self::TransferRequested => 'طلب نقل',
            self::TransferEscalated => 'تصعيد نقل',
            self::TransferAccepted => 'قبول نقل',
            self::TransferRejected => 'رفض نقل',
            self::TransferClosed => 'إغلاق طلب نقل',
            self::LogicalDeleted => 'حذف منطقي',
            self::Restored => 'استرجاع',
            self::FinalDeleted => 'محو نهائي',
        };
    }
}
