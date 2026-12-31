<?php

namespace App\Enums;

enum StatusEventType: string
{
    case Created = 'created';
    case Updated = 'updated';
    case ContributionAdded = 'contribution_added';
    case ContributionEdited = 'contribution_edited';
    case ContributionWithdrawn = 'contribution_withdrawn';
    case BatchReceived = 'batch_received';
    case ExternalReceipt = 'external_receipt';
    case Released = 'released';
    case Closed = 'closed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Created => 'إنشاء الطلب',
            self::Updated => 'تعديل الطلب',
            self::ContributionAdded => 'إضافة مساهمة',
            self::ContributionEdited => 'تعديل مساهمة',
            self::ContributionWithdrawn => 'سحب مساهمة',
            self::BatchReceived => 'استلام دفعة',
            self::ExternalReceipt => 'استلام خارجي',
            self::Released => 'تحرير',
            self::Closed => 'إغلاق',
            self::Cancelled => 'إلغاء',
        };
    }
}
