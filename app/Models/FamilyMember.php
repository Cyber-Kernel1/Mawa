<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FamilyMember extends Model
{
    protected $table = 'members_family';

    protected $casts = [
        'national_id' => 'encrypted',
        'illness' => 'encrypted',
    ];

    protected $hidden = [
        'national_id',
        'national_id_hash',
        'active_id_hash',
        'illness',
    ];

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class, 'family_id');
    }

    public function healthFollowupUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'health_followup_user_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(FamilyLog::class, 'family_member_id');
    }
}