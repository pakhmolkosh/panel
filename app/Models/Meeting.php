<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * صورتجلسه — با امضای دیجیتال سادهٔ اعضای حاضر.
 */
class Meeting extends Model
{
    protected $fillable = [
        'workspace_id',
        'project_id',
        'title',
        'meeting_date',
        'agenda',
        'decisions',
        'status',
        'created_by',
    ];

    protected $casts = [
        'meeting_date' => 'date',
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

    public function attendees(): BelongsToMany
    {
        return $this->belongsToMany(User::class)
            ->withPivot('signed_at')
            ->withTimestamps();
    }

    /** آیا کاربر صورتجلسه را امضا کرده؟ */
    public function isSignedBy(User $user): bool
    {
        return $this->attendees()
            ->where('users.id', $user->id)
            ->whereNotNull('signed_at')
            ->exists();
    }

    /** تعداد امضاها */
    public function signedCount(): int
    {
        return $this->attendees()->whereNotNull('signed_at')->count();
    }
}
