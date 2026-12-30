<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    protected $table = 'organizations';

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'organization_id');
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(Contribution::class, 'organization_id');
    }
}
