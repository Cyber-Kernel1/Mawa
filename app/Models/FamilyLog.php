<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FamilyLog extends Model
{
    protected $table = 'logs_family';
    public const UPDATED_AT = null;

    public function shelter(): BelongsTo
    {
        return $this->belongsTo(Shelter::class, 'shelter_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function family(): BelongsTo
    {
        return $this->belongsTo(Family::class, 'family_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(FamilyMember::class, 'family_member_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(FamilyLog::class, 'parent_log_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(FamilyLog::class, 'parent_log_id');
    }

    public function oldShelter(): BelongsTo
    {
        return $this->belongsTo(Shelter::class, 'old_shelter_id');
    }
}
