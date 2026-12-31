<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Shelter;
use App\Models\User;

/**
 * سياسة مراكز الإيواء (FR-02، FR-06، القسم 3.3).
 *
 * 1) الأدمن: يشوف ويضيف ويعدّل ويعطّل أي مركز.
 * 2) مدير المركز: يشوف ويعدّل مركزه فقط، ولا يضيف مراكز ولا يعطّلها.
 * 3) باقي الأدوار: لا تشوف ولا تعدّل المراكز.
 *
 * Laravel يربطها تلقائياً بالموديل Shelter (اسم الملف ShelterPolicy).
 * لا يوجد before()، فأي قدرة غير معرّفة هنا مرفوضة (fail-closed).
 */
class ShelterPolicy
{
    /** هل المستخدم أدمن نشط؟ */
    private function isActiveAdmin(User $actor): bool
    {
        return $actor->status === UserStatus::Active
            && $actor->role === UserRole::Admin;
    }

    /** هل المستخدم مدير مركز نشط ومرتبط بمركز؟ */
    private function isActiveShelterManager(User $actor): bool
    {
        return $actor->status === UserStatus::Active
            && $actor->role === UserRole::ShelterManager
            && $actor->shelter_id !== null;
    }

    /** هل المركز هو مركز المستخدم نفسه؟ */
    private function isOwnShelter(User $actor, Shelter $shelter): bool
    {
        return (int) $actor->shelter_id === (int) $shelter->id;
    }

    /** فتح شاشة المراكز. قائمة مدير المركز تُقصر على مركزه في الكنترولر. */
    public function viewAny(User $actor): bool
    {
        return $this->isActiveAdmin($actor) || $this->isActiveShelterManager($actor);
    }

    /** عرض مركز: الأدمن أي مركز، ومدير المركز مركزه فقط. */
    public function view(User $actor, Shelter $shelter): bool
    {
        if ($this->isActiveAdmin($actor)) {
            return true;
        }

        return $this->isActiveShelterManager($actor)
            && $this->isOwnShelter($actor, $shelter);
    }

    /** إضافة مركز جديد: الأدمن فقط. */
    public function create(User $actor): bool
    {
        return $this->isActiveAdmin($actor);
    }

    /**
     * تعديل مركز: الأدمن أي مركز، ومدير المركز مركزه فقط.
     *
     * تنبيه: حقل status لا يُقبل من فورم مدير المركز. تغيير الحالة
     * (تعطيل أو إغلاق) يمر عبر disable() وهي للأدمن فقط.
     */
    public function update(User $actor, Shelter $shelter): bool
    {
        if ($this->isActiveAdmin($actor)) {
            return true;
        }

        return $this->isActiveShelterManager($actor)
            && $this->isOwnShelter($actor, $shelter);
    }

    /**
     * تعطيل مركز: الأدمن فقط، حتى لو كان المدير يدير هذا المركز.
     * التحقق من الإقامات النشطة والطلبات المفتوحة (FR-07) يتم في الخدمة،
     * لا في السياسة.
     */
    public function disable(User $actor, Shelter $shelter): bool
    {
        return $this->isActiveAdmin($actor);
    }
}
