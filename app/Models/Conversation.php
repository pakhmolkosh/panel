<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * گفتگو — چت شخصی، گروه، کانال گروهی پروژه و ... .
 */
class Conversation extends Model
{
    protected $fillable = [
        'workspace_id',
        'type',
        'name',
        'project_id',
        'created_by',
    ];

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot('last_read_at')
            ->withTimestamps();
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->with('user');
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany('id');
    }

    /* ----------------------------- منطق ----------------------------- */

    /** چت شخصی بین دو نفر — اگر از قبل وجود دارد همان را برمی‌گرداند */
    public static function privateBetween(User $a, User $b): Conversation
    {
        $existing = static::query()
            ->where('type', 'private')
            ->whereHas('participants', fn ($q) => $q->where('users.id', $a->id))
            ->whereHas('participants', fn ($q) => $q->where('users.id', $b->id))
            ->first();

        if ($existing) {
            return $existing;
        }

        $conversation = static::create([
            'workspace_id' => $a->workspace_id,
            'type' => 'private',
        ]);
        $conversation->participants()->sync([$a->id, $b->id]);

        return $conversation;
    }

    /** شمارش پیام‌های نخوانده برای یک کاربر (بر اساس زمان آخرین بازدید) */
    public function unreadCountFor(User $user): int
    {
        $lastRead = $this->participants()
            ->where('users.id', $user->id)
            ->first()
            ?->pivot->last_read_at;

        return $this->messages()
            ->where('user_id', '!=', $user->id)
            ->when($lastRead, fn ($q) => $q->where('created_at', '>', $lastRead))
            ->count();
    }
}
