<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * وظیفه — با امکانات کامل میزیتو:
 * چند انجام‌دهنده، چک‌لیست، برچسب، وزن (اولویت)، تکرارشونده،
 * مهلت، پیوست، گزارش/کامنت، فاز گانت و وابستگی.
 */
class Task extends Model
{
    protected $fillable = [
        'project_id',
        'workspace_id',
        'phase_id',
        'customer_id',
        'title',
        'description',
        'status',
        'priority',
        'start_date',
        'due_date',
        'recurring',
        'sort',
        'created_by',
        'completed_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'due_date' => 'date',
        'completed_at' => 'datetime',
    ];

    /* ----------------------------- روابط ----------------------------- */

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    public function phase(): BelongsTo
    {
        return $this->belongsTo(GanttPhase::class, 'phase_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** انجام‌دهنده‌ها (یک یا چند نفر؛ یا هیچ‌کس) */
    public function assignees(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function labels(): BelongsToMany
    {
        return $this->belongsToMany(Label::class);
    }

    public function checklistItems(): HasMany
    {
        return $this->hasMany(ChecklistItem::class)->orderBy('sort')->orderBy('id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(TaskComment::class)->with('user')->orderBy('created_at');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }

    /** وظیفه‌هایی که این وظیفه به آن‌ها وابسته است (قبلی‌ها) */
    public function dependsOn(): BelongsToMany
    {
        return $this->belongsToMany(Task::class, 'task_dependencies', 'task_id', 'depends_on_task_id');
    }

    /** وظیفه‌هایی که به این وظیفه وابسته‌اند (بعدی‌ها) */
    public function dependents(): BelongsToMany
    {
        return $this->belongsToMany(Task::class, 'task_dependencies', 'depends_on_task_id', 'task_id');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'subject_id')
            ->where('subject_type', static::class)
            ->with('user')
            ->orderByDesc('created_at');
    }

    /* ----------------------------- وضعیت ----------------------------- */

    /** آیا وظیفه نسبت به مهلت تأخیر دارد؟ (مهلت گذشتهٔ پایان همان روز) */
    public function isLate(): bool
    {
        return $this->status !== 'done'
            && $this->due_date !== null
            && $this->due_date->copy()->endOfDay()->isPast();
    }

    /** آیا این وظیفه با علامت زدن به «done» زنجیرهٔ بعدی را آزاد می‌کند؟ */
    public function releaseDependents(): void
    {
        if ($this->status !== 'done') {
            return;
        }

        foreach ($this->dependents as $dependent) {
            foreach ($dependent->assignees as $assignee) {
                $assignee->notify(new \App\Notifications\DependencyReleased($this, $dependent));
            }
        }
    }

    /** رنگ وضعیت — برای نوار گانت (مطابق رنگ‌های میزیتو) */
    public function ganttColor(): string
    {
        return match ($this->status) {
            'done' => '#9ca3af', // خاکستری — انجام‌شده
            'doing' => '#2563eb', // آبی — در حال انجام
            default => $this->isLate() ? '#dc2626' : '#d97706', // قرمز تأخیر / کهربایی زمان‌دار
        };
    }
}
