<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\User;

/**
 * سياسة إدارة الحسابات (FR-02، FR-04، FR-06، القسم 3.3).
 *
 * 1) الأدمن: يشوف ويضيف ويعدّل ويعطّل أي حساب.
 * 2) مدير المركز: نفس العمليات على حسابات مركزه فقط، ولا يعطّل نفسه.
 * 3) باقي الأدوار: لا صلاحية على الحسابات.
 */
class UserPolicy
{
    private function canManageAccounts(User $actor): bool
    {
        return $actor->status === UserStatus::Active
            && in_array($actor->role, [UserRole::Admin, UserRole::ShelterManager], true);
    }

    private function inScope(User $actor, User $target): bool
    {
        if ($actor->role === UserRole::Admin) {
            return true;
        }

        return $actor->shelter_id !== null
            && (int) $actor->shelter_id === (int) $target->shelter_id;
    }

    public function viewAny(User $actor): bool
    {
        return $this->canManageAccounts($actor);
    }

    public function view(User $actor, User $target): bool
    {
        return $this->canManageAccounts($actor)
            && $this->inScope($actor, $target);
    }

    public function create(User $actor): bool
    {
        return $this->canManageAccounts($actor);
    }

    public function update(User $actor, User $target): bool
    {
        return $this->canManageAccounts($actor)
            && $this->inScope($actor, $target);
    }

    public function disable(User $actor, User $target): bool
    {
        if ((int) $actor->id === (int) $target->id) {
            return false;
        }

        return $this->canManageAccounts($actor)
            && $this->inScope($actor, $target);
    }
}