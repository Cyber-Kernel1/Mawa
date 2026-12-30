<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NeedType extends Model
{
    protected $table = 'types_need';

    public function needsRequests(): HasMany
    {
        return $this->hasMany(NeedsRequest::class, 'need_type_id');
    }
}
