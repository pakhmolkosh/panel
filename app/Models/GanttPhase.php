<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * فاز گانت چارت — وظیفه‌ها زیر فازها گروه می‌شوند و نوار فاز از
 * اولین وظیفه تا آخرین وظیفهٔ آن محاسبه می‌شود.
 */
class GanttPhase extends Model
{
    protected $fillable = ['project_id', 'name', 'sort'];

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'phase_id');
    }
}
