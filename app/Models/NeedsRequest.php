<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NeedsRequest extends Model
{
    protected $table = 'requests_needs';

    public function shelter(): BelongsTo
    {
        return $this->belongsTo(Shelter::class, 'shelter_id');
    }

    public function needType(): BelongsTo
    {
        return $this->belongsTo(NeedType::class, 'need_type_id');
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(Contribution::class, 'needs_request_id');
    }

    public function statusLogs(): HasMany
    {
        return $this->hasMany(RequestStatusLog::class, 'needs_request_id');
    }
}
