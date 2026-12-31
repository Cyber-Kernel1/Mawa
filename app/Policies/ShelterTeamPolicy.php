<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\ShelterTeam;
use App\Models\User;

/**
 * سياسة فرق المركز (FR-39، FR-42، القسم 3.3).
 *
 * 1) الأدمن: يشوف كل الفرق.
 * 2) مدير المركز: يشوف ويضيف ويعدّل فرق مركزه فقط.
 * 3) رئيس الفريق: يشوف فريقه فقط، ولا يعدّل تكوين الفريق.
 * 4) باقي الأدوار: لا صلاحية.
 *
 * Laravel يربطها تلقائياً بالموديل ShelterTeam (اسم الملف ShelterTeamPolicy).
 * لا يوجد before()، فأي قدرة غير معرّفة هنا مرفوضة (fail-closed).
 */
class ShelterTeamPolicy
{
    /** هل المستخدم نشط؟ */
    private function isActive(User $actor): bool
    {
        return $actor->status === UserStatus::Active;
    }

    /** هل المستخدم أدمن نشط؟ */
    private function isActiveAdmin(User $actor): bool
    {
        return $this->isActive($actor) && $actor->role === UserRole::Admin;
    }

    /** هل المستخدم مدير مركز نشط ومرتبط بمركز؟ */
    private function isActiveShelterManager(User $actor): bool
    {
        return $this->isActive($actor)
            && $actor->role === UserRole::ShelterManager
            && $actor->shelter_id !== null;
    }

    /** هل الفريق يتبع مركز المستخدم؟ */
    private function isInSameShelter(User $actor, ShelterTeam $team): bool
    {
        return (int) $actor->shelter_id === (int) $team->shelter_id;
    }

    /** هل المستخدم هو رئيس هذا الفريق؟ */
    private function isTeamLeader(User $actor, ShelterTeam $team): bool
    {
        return $this->isActive($actor)
            && $actor->role === UserRole::TeamLeader
            && (int) $actor->id === (int) $team->leader_user_id;
    }

    /** فتح شاشة الفرق. الأدمن ومدير المركز فقط، والقائمة تُقصر على المركز في الكنترولر. */
    public function viewAny(User $actor): bool
    {
        return $this->isActiveAdmin($actor) || $this->isActiveShelterManager($actor);
    }

    /** عرض فريق: الأدمن أي فريق، مدير المركز فريق مركزه، رئيس الفريق فريقه. */
    public function view(User $actor, ShelterTeam $team): bool
    {
        if ($this->isActiveAdmin($actor)) {
            return true;
        }

        if ($this->isActiveShelterManager($actor) && $this->isInSameShelter($actor, $team)) {
            return true;
        }

        return $this->isTeamLeader($actor, $team);
    }

    /** إضافة فريق: مدير المركز لمركزه فقط، والأدمن أي مركز. */
    public function create(User $actor): bool
    {
        return $this->isActiveAdmin($actor) || $this->isActiveShelterManager($actor);
    }

    /**
     * تعديل تكوين الفريق (الاسم، النوع، عدد الأعضاء، الرئيس).
     * مدير المركز لفريق مركزه فقط. رئيس الفريق لا يعدّل التكوين.
     */
    public function update(User $actor, ShelterTeam $team): bool
    {
        if ($this->isActiveAdmin($actor)) {
            return true;
        }

        return $this->isActiveShelterManager($actor)
            && $this->isInSameShelter($actor, $team);
    }

    /**
     * تعطيل أو حذف الفريق: مدير المركز لفريق مركزه فقط.
     * الأنشطة تبقى مرتبطة بالفريق (FR-39)، فالحذف الفعلي يُمنع في الخدمة.
     */
    public function delete(User $actor, ShelterTeam $team): bool
    {
        return $this->update($actor, $team);
    }
}
