<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Family extends Model
{
    protected $table = 'families';
    protected $casts = ['phone' => 'encrypted', 'arrival_date' => 'date', 'departed_at' => 'date', 'consent_confirmed_at' => 'datetime'];
    protected $hidden = ['phone'];

    public function shelter(): BelongsTo
    {
        return $this->belongsTo(Shelter::class, 'shelter_id');
    }

    public function consentConfirmedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'consent_confirmed_by');
    }

    public function members(): HasMany
    {
        return $this->hasMany(FamilyMember::class, 'family_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(FamilyLog::class, 'family_id');
    }
}
