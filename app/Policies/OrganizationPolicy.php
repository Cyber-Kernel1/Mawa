<?php

namespace App\Policies;

use App\Enums\OrganizationStatus;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Organization;
use App\Models\User;

/**
 * سياسة الجهات الداعمة (FR-05، القسم 3.3).
 *
 * 1) إدارة الجهات (عرض، إضافة، تعديل، اعتماد، إيقاف): الأدمن فقط.
 * 2) الجهة تُنشأ بحالة pending، ولا تُعتمد إلا بقرار الأدمن.
 * 3) الاعتماد من pending فقط، والإيقاف من approved فقط.
 * 4) باقي الأدوار: لا صلاحية على الجهات.
 *
 * Laravel يربطها تلقائياً بالموديل Organization (اسم الملف OrganizationPolicy).
 * لا يوجد before()، فأي قدرة غير معرّفة هنا مرفوضة (fail-closed).
 */
class OrganizationPolicy
{
    /** هل المستخدم أدمن نشط؟ */
    private function isActiveAdmin(User $actor): bool
    {
        return $actor->status === UserStatus::Active
            && $actor->role === UserRole::Admin;
    }

    /** فتح شاشة الجهات (قائمة الاعتماد وغيرها). */
    public function viewAny(User $actor): bool
    {
        return $this->isActiveAdmin($actor);
    }

    /** عرض جهة. */
    public function view(User $actor, Organization $organization): bool
    {
        return $this->isActiveAdmin($actor);
    }

    /**
     * إضافة جهة.
     * الأدمن ينشئ الجهة عند إنشاء حساب جهة داعمة من شاشة الحسابات،
     * لأن users.organization_id إلزامي لدور organization.
     */
    public function create(User $actor): bool
    {
        return $this->isActiveAdmin($actor);
    }

    /**
     * تعديل بيانات الجهة (الاسم، الهاتف الرسمي).
     * لا يغيّر الحالة، والحالة تمر عبر approve() و suspend() فقط.
     */
    public function update(User $actor, Organization $organization): bool
    {
        return $this->isActiveAdmin($actor);
    }

    /** اعتماد الجهة: من حالة pending فقط. */
    public function approve(User $actor, Organization $organization): bool
    {
        return $this->isActiveAdmin($actor)
            && $organization->status === OrganizationStatus::Pending;
    }

    /** إيقاف الجهة: من حالة approved فقط، وسبب الإيقاف إلزامي (يُفرض في الفورم). */
    public function suspend(User $actor, Organization $organization): bool
    {
        return $this->isActiveAdmin($actor)
            && $organization->status === OrganizationStatus::Approved;
    }
}
