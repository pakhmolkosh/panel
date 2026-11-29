<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * پروژه.
 *
 * دسترسی:
 *   - اعضای پروژه (project_user) آن را می‌بینند
 *   - مدیر/مالک میزکار همهٔ پروژه‌ها را می‌بینند و مدیریت می‌کنند
 *   - مدیر پروژه (pivot role=manager) تنظیمات همان پروژه را عوض می‌کند
 */
class Project extends Model
{
    protected $fillable = [
        'workspace_id',
        'name',
        'description',
        'color',
        'status',
        'deadline',
        'created_by',
    ];

    protected $casts = [
        'deadline' => 'date',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withPivot('role');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    public function phases(): HasMany
    {
        return $this->hasMany(GanttPhase::class)->orderBy('sort');
    }

    /** گروه گفتگوی خودکار این پروژه */
    public function groupChat(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function meetings(): HasMany
    {
        return $this->hasMany(Meeting::class);
    }

    /* ----------------------------- منطق ----------------------------- */

    /** آیا کاربر عضو این پروژه است؟ */
    public function hasMember(User $user): bool
    {
        return $this->members()->where('users.id', $user->id)->exists();
    }

    /** آیا کاربر مدیر این پروژه است؟ (مدیر پروژه یا مدیر/مالک میزکار) */
    public function canManage(User $user): bool
    {
        return $user->isAdmin()
            || $this->members()
                ->where('users.id', $user->id)
                ->wherePivot('role', 'manager')
                ->exists();
    }

    /** درصد پیشرفت = نسبت وظایف انجام‌شده */
    public function progressPercent(): int
    {
        $total = $this->tasks()->count();

        if ($total === 0) {
            return 0;
        }

        return (int) round($this->tasks()->where('status', 'done')->count() * 100 / $total);
    }

    /** پیشرفت به تفکیک هر عضو — برای داشبورد کناری پروژه */
    public function memberBoardProgress(): \Illuminate\Support\Collection
    {
        return $this->members->map(function (User $member) {
            $total = $this->tasks()->whereHas('assignees', fn ($q) => $q->where('users.id', $member->id))->count();
            $done = $this->tasks()->where('status', 'done')
                ->whereHas('assignees', fn ($q) => $q->where('users.id', $member->id))->count();

            return [
                'user' => $member,
                'total' => $total,
                'done' => $done,
                'percent' => $total ? (int) round($done * 100 / $total) : 0,
            ];
        });
    }
}
