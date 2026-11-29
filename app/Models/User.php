<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * کاربر — عضو میزکار.
 *
 * نقش‌ها (role):
 *   owner  → مالک میزکار؛ بالاترین دسترسی (تنها یک نفر در هر میزکار)
 *   admin  → مدیر؛ مدیریت اعضا، پروژه‌ها و همهٔ ماژول‌ها
 *   member → عضو معمولی؛ فقط پروژه‌هایی که عضوشان است
 *
 * ورود با موبایل + رمز. کاربر غیرفعال (is_active=false) اجازهٔ ورود ندارد.
 */
class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'workspace_id',
        'name',
        'mobile',
        'password',
        'role',
        'is_active',
        'avatar_color',
        'job_title',
        'birth_date',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
        'is_active' => 'boolean',
        'birth_date' => 'date',
    ];

    /* ----------------------------- روابط ----------------------------- */

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    /** پروژه‌هایی که کاربر عضو آن است (با نقش داخل پروژه) */
    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class)->withPivot('role');
    }

    /** وظیفه‌هایی که انجام‌دهندهٔ آن است */
    public function tasks(): BelongsToMany
    {
        return $this->belongsToMany(Task::class)->withTimestamps();
    }

    /** گفتگوهایی که کاربر عضو آن است */
    public function conversations(): BelongsToMany
    {
        return $this->belongsToMany(Conversation::class)
            ->withPivot('last_read_at')
            ->withTimestamps();
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }

    /* ----------------------------- دسترسی‌ها ----------------------------- */

    /** آیا کاربر مالک میزکار خودش است؟ */
    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    /** مدیر میزکار = مالک یا ادمین */
    public function isAdmin(): bool
    {
        return in_array($this->role, ['owner', 'admin'], true);
    }

    /** رنگ بعدی برای آواتار — چرخهٔ پالت مینیمال */
    public const AVATAR_COLORS = ['#2563eb', '#16a34a', '#d97706', '#dc2626', '#7c3aed', '#0891b2', '#db2777', '#4f46e5'];

    public static function pickAvatarColor(): string
    {
        return static::AVATAR_COLORS[array_rand(static::AVATAR_COLORS)];
    }

    /** حروف اول نام برای آواتار متنی */
    public function initials(): string
    {
        $parts = preg_split('/\s+/u', trim($this->name)) ?: [];

        return mb_substr($parts[0] ?? '', 0, 1).(isset($parts[1]) ? mb_substr($parts[1], 0, 1) : '');
    }
}
