<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\TeamActivity;
use App\Models\User;

/**
 * سياسة أنشطة الفرق (FR-40 إلى FR-42، القسم 3.3).
 *
 * 1) الأدمن: يشوف كل الأنشطة، ولا يضيفها ولا يعدّلها ولا ينفّذها.
 * 2) مدير المركز: يشوف أنشطة مركزه فقط، ولا يعدّل تفاصيل النشاط.
 * 3) رئيس الفريق: يشوف أنشطة مركزه، ويضيف وينفّذ ويعدّل أنشطة فريقه فقط.
 * 4) باقي الأدوار: لا صلاحية.
 *
 * النشاط لا يحمل shelter_id، فالنطاق يمر عبر الفريق:
 * TeamActivity::team ← ShelterTeam (shelter_team_id)، ومنه team->shelter_id
 * و team->leader_user_id.
 *
 * Laravel يربطها تلقائياً بالموديل TeamActivity (اسم الملف TeamActivityPolicy).
 * لا يوجد before()، فأي قدرة غير معرّفة هنا مرفوضة (fail-closed).
 */
class TeamActivityPolicy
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

    /** هل المستخدم رئيس فريق نشط؟ */
    private function isActiveTeamLeader(User $actor): bool
    {
        return $this->isActive($actor) && $actor->role === UserRole::TeamLeader;
    }

    /** هل المستخدم مدير مركز نشط ومرتبط بمركز؟ */
    private function isActiveShelterManager(User $actor): bool
    {
        return $this->isActive($actor)
            && $actor->role === UserRole::ShelterManager
            && $actor->shelter_id !== null;
    }

    /** هل النشاط تابع لمركز المستخدم؟ */
    private function isInOwnShelter(User $actor, TeamActivity $activity): bool
    {
        $team = $activity->team;

        return $team !== null
            && $actor->shelter_id !== null
            && (int) $team->shelter_id === (int) $actor->shelter_id;
    }

    /** هل النشاط تابع لفريق يقوده هذا المستخدم؟ */
    private function leadsActivityTeam(User $actor, TeamActivity $activity): bool
    {
        $team = $activity->team;

        return $team !== null
            && (int) $team->leader_user_id === (int) $actor->id;
    }

    /** فتح شاشة الأنشطة: الأدمن، ومدير المركز، ورئيس الفريق. */
    public function viewAny(User $actor): bool
    {
        return $this->isActiveAdmin($actor)
            || $this->isActiveShelterManager($actor)
            || $this->isActiveTeamLeader($actor);
    }

    /**
     * عرض نشاط.
     * الأدمن: أي نشاط. مدير المركز ورئيس الفريق: أنشطة مركزهما فقط.
     *
     * تنبيه أداء: استخدم TeamActivity::with('team') في أي قائمة تعرض الأنشطة.
     */
    public function view(User $actor, TeamActivity $activity): bool
    {
        if ($this->isActiveAdmin($actor)) {
            return true;
        }

        return ($this->isActiveShelterManager($actor) || $this->isActiveTeamLeader($actor))
            && $this->isInOwnShelter($actor, $activity);
    }

    /**
     * إضافة نشاط: رئيس الفريق فقط.
     * النطاق يُثبَّت في الكنترولر: shelter_team_id يُؤخذ من فريق المستخدم
     * ولا يُقبل من الفورم.
     */
    public function create(User $actor): bool
    {
        return $this->isActiveTeamLeader($actor);
    }

    /**
     * تعديل نشاط (العنوان، التاريخ، المكان، الإلغاء): رئيس الفريق لنشاط فريقه فقط.
     */
    public function update(User $actor, TeamActivity $activity): bool
    {
        return $this->isActiveTeamLeader($actor)
            && $this->leadsActivityTeam($actor, $activity);
    }

    /**
     * تسجيل تنفيذ النشاط (status = done مع عدد المشاركين): رئيس الفريق لنشاط فريقه فقط.
     *
     * شرط "لا تنفيذ لنشاط ملغى" يُفرض في الخدمة لأن السياسة تجيب "هل يحق؟" فقط.
     */
    public function complete(User $actor, TeamActivity $activity): bool
    {
        return $this->isActiveTeamLeader($actor)
            && $this->leadsActivityTeam($actor, $activity);
    }
}