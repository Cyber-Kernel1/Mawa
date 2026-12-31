<?php

namespace App\Models;

use App\Enums\ActivityStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeamActivity extends Model
{
    use HasFactory;

    protected $table = 'activities_team';

    protected $fillable = [
        'shelter_team_id',
        'created_by',
        'title',
        'activity_date',
        'activity_time',
        'location',
        'status',
        'participants_count',
    ];

    protected function casts(): array
    {
        return [
            'status' => ActivityStatus::class,
            'activity_date' => 'date',
            'participants_count' => 'integer',
        ];
    }

    /* ---------- Belongs To ---------- */

    public function team(): BelongsTo
    {
        return $this->belongsTo(ShelterTeam::class, 'shelter_team_id');
    }

    /** Kept even after the creator's account is disabled (FR-40). */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}