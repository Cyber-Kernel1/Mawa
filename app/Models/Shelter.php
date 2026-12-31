<?php

namespace App\Models;

use App\Enums\Region;
use App\Enums\ShelterStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shelter extends Model
{
    use HasFactory;

    protected $table = 'shelters';

    protected $fillable = [
        'name',
        'region',
        'capacity',
        'services',
        'phone_contact',
        'status',
        'occupancy_confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'region' => Region::class,
            'status' => ShelterStatus::class,
            'capacity' => 'integer',
            'services' => 'array',
            'occupancy_confirmed_at' => 'datetime',
        ];
    }

    /* ---------- Has Many ---------- */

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

    /** Transfer logs where this shelter was the previous (outgoing) shelter. */
    public function transferOutLogs(): HasMany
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