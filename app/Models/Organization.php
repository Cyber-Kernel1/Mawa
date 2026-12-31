<?php

namespace App\Models;

use App\Enums\OrganizationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    use HasFactory;

    protected $table = 'organizations';

    protected $fillable = [
        'name',
        'phone_official',
        'status',
        'status_reason',
        'status_changed_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrganizationStatus::class,
            'status_changed_at' => 'datetime',
        ];
    }

    /* ---------- Has Many ---------- */

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'organization_id');
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(Contribution::class, 'organization_id');
    }

    /* ---------- Helpers ---------- */

    /** BR-07: only approved organizations may use the system. */
    public function isApproved(): bool
    {
        return $this->status === OrganizationStatus::Approved;
    }
}
