<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    protected $fillable = [
        'conversation_id',
        'user_id',
        'type',
        'body',
        'file_path',
        'file_name',
        'file_size',
        'file_mime',
        'poll_id',
    ];

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function poll(): BelongsTo
    {
        return $this->belongsTo(Poll::class);
    }

    /** پیام‌های بعد از یک id معین — برای polling زندهٔ چت */
    public function scopeAfterId(Builder $query, int $id): Builder
    {
        return $query->where('id', '>', $id);
    }

    public function isFile(): bool
    {
        return $this->type === 'file';
    }
}
