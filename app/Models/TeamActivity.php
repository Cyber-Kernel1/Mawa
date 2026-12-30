<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TeamActivity extends Model
{
    protected $table = 'activities_team';

    public function team(): BelongsTo
    {
        return $this->belongsTo(ShelterTeam::class, 'shelter_team_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
