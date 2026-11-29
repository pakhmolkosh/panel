<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * پیوست وظیفه — فایل خارج از public ذخیره شده و فقط با Policy دانلود می‌شود.
 */
class Attachment extends Model
{
    protected $fillable = ['task_id', 'user_id', 'path', 'original_name', 'size', 'mime'];

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** حجم خوانا (KB / MB) */
    public function humanSize(): string
    {
        if ($this->size >= 1048576) {
            return round($this->size / 1048576, 1).' MB';
        }

        return max(1, (int) round($this->size / 1024)).' KB';
    }

    public function isImage(): bool
    {
        return str_starts_with($this->mime, 'image/');
    }

    public function isAudio(): bool
    {
        return str_starts_with($this->mime, 'audio/');
    }
}
