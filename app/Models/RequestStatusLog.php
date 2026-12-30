<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequestStatusLog extends Model
{
    protected $table = 'logs_status_request';
    public const UPDATED_AT = null;

    public function needsRequest(): BelongsTo
    {
        return $this->belongsTo(NeedsRequest::class, 'needs_request_id');
    }

    public function contribution(): BelongsTo
    {
        return $this->belongsTo(Contribution::class, 'contribution_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
