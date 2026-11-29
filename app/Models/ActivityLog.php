<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * لاگ فعالیت — «سابقهٔ تغییرات» وظیفه‌ها و پروژه‌ها.
 * immutable: فقط ساخته می‌شود، هرگز آپدیت نمی‌شود.
 */
class ActivityLog extends Model
{
    protected $fillable = [
        'workspace_id',
        'user_id',
        'subject_type',
        'subject_id',
        'action',
        'description',
        'created_at',
    ];

    /** ساختن لاگ جدید — helper واحد برای همهٔ ماژول‌ها */
    public static function record(User $user, $subject, string $action, string $description): void
    {
        static::create([
            'workspace_id' => $user->workspace_id,
            'user_id' => $user->id,
            'subject_type' => $subject ? $subject::class : null,
            'subject_id' => $subject?->id,
            'action' => $action,
            'description' => $description,
            'created_at' => now(),
        ]);
    }

    /** متغیر timestamps=false چون updated_at لازم نیست */
    public $timestamps = false;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }
}
