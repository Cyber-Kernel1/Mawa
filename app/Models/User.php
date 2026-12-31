<?php

namespace App\Models;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'shelter_id',
        'organization_id',
        'role',
        'name',
        'email',
        'password',
        'status',
        'activation_token_hash',
        'activation_expires_at',
        'last_seen_at',
        'absences',
        'shifts',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'activation_token_hash',
    ];

    protected function casts(): array
    {
        return [
            'role' => UserRole::class,
            'status' => UserStatus::class,
            'password' => 'hashed',
            'activation_expires_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'absences' => 'array',
            'shifts' => 'array',
        ];
    }

    /* ---------- Belongs To ---------- */

    public function shelter(): BelongsTo
    {
        return $this->belongsTo(Shelter::class, 'shelter_id');
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'organization_id');
    }

    /* ---------- Has Many / Has One ---------- */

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