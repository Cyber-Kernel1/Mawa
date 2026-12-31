<?php

namespace App\Models;

use App\Enums\TeamType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShelterTeam extends Model
{
    use HasFactory;

    protected $table = 'teams_shelter';

    protected $fillable = [
        'shelter_id',
        'leader_user_id',
        'name',
        'type',
        'members_count',
        'contact_phone',
    ];

    protected function casts(): array
    {
        return [
            'type' => TeamType::class,
            'members_count' => 'integer',
        ];
    }

    /* ---------- Belongs To ---------- */

    public function shelter(): BelongsTo
    {
        return $this->belongsTo(Shelter::class, 'shelter_id');
    }

    public function leader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'leader_user_id');
    }

    /* ---------- Has Many ---------- */

    public function activities(): HasMany
    {
        return $this->hasMany(TeamActivity::class, 'shelter_team_id');
    }
}