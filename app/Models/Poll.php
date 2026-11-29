<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * نظرسنجی داخل گفتگو.
 */
class Poll extends Model
{
    protected $fillable = ['workspace_id', 'user_id', 'question', 'options', 'closes_at'];

    protected $casts = [
        'options' => 'array',
        'closes_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    public function votes(): HasMany
    {
        return $this->hasMany(PollVote::class);
    }

    /** آیا نظرسنجی برای رأی دادن باز است؟ */
    public function isOpen(): bool
    {
        return $this->closes_at === null || $this->closes_at->isFuture();
    }

    /** آیا کاربر رأی داده؟ — آرایهٔ خود گزینه را هم برمی‌گرداند */
    public function voteOf(User $user): ?PollVote
    {
        return $this->votes()->where('user_id', $user->id)->first();
    }

    /**
     * نتایج تجمیعی به تفکیک گزینه:
     * [['index'=>0,'count'=>3], ...]
     */
    public function results(): array
    {
        $counts = $this->votes()
            ->selectRaw('option_index, count(*) as total')
            ->groupBy('option_index')
            ->pluck('total', 'option_index');

        $results = [];
        foreach (($this->options ?? []) as $i => $option) {
            $results[] = [
                'index' => $i,
                'option' => $option,
                'count' => (int) ($counts[$i] ?? 0),
            ];
        }

        return $results;
    }
}
