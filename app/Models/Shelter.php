<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shelter extends Model
{
    protected $table = 'shelters';
    protected $casts = ['services' => 'array', 'occupancy_confirmed_at' => 'datetime'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'shelter_id');
    }

    public function families(): HasMany
    {
        return $this->hasMany(Family::class, 'shelter_id');
    }

    public function familyLogs(): HasMany
    {
        return $this->hasMany(FamilyLog::class, 'shelter_id');
    }

    public function incomingAsOldLogs(): HasMany
    {
        return $this->hasMany(FamilyLog::class, 'old_shelter_id');
    }

    public function needsRequests(): HasMany
    {
        return $this->hasMany(NeedsRequest::class, 'shelter_id');
    }

    public function teams(): HasMany
    {
        return $this->hasMany(ShelterTeam::class, 'shelter_id');
    }
}
