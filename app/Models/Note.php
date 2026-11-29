<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * یادداشت شخصی — فقط سازنده به آن دسترسی دارد.
 */
class Note extends Model
{
    protected $fillable = ['workspace_id', 'user_id', 'title', 'body', 'is_archived'];

    protected $casts = [
        'is_archived' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }
}
