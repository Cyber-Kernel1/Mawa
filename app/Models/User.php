<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $hidden = ['password', 'remember_token', 'activation_token_hash'];
    protected $casts = ['password' => 'hashed', 'activation_expires_at' => 'datetime'];

    public function shelter(): BelongsTo
    {
        return $this->belongsTo(Shelter::class, 'shelter_id');
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    public function consentedFamilies(): HasMany
    {
        return $this->hasMany(Family::class, 'consent_confirmed_by');
    }

    public function followupMembers(): HasMany
    {
        return $this->hasMany(FamilyMember::class, 'health_followup_user_id');
    }

    public function familyLogs(): HasMany
    {
        return $this->hasMany(FamilyLog::class, 'user_id');
    }

    public function requestStatusLogs(): HasMany
    {
        return $this->hasMany(RequestStatusLog::class, 'user_id');
    }

    public function ledTeam(): HasOne
    {
        return $this->hasOne(ShelterTeam::class, 'leader_user_id');
    }

    public function createdActivities(): HasMany
    {
        return $this->hasMany(TeamActivity::class, 'created_by');
    }
}
