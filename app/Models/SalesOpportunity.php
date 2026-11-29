<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * فرصت فروش.
 */
class SalesOpportunity extends Model
{
    protected $fillable = [
        'workspace_id',
        'customer_id',
        'title',
        'amount',
        'stage',
        'expected_close_date',
        'description',
        'created_by',
    ];

    protected $casts = [
        'expected_close_date' => 'date',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function stageLabel(): string
    {
        return match ($this->stage) {
            'new' => 'جدید',
            'contacted' => 'تماس گرفته‌شده',
            'negotiating' => 'در مذاکره',
            'won' => 'برد',
            'lost' => 'باخت',
            default => $this->stage,
        };
    }

    public function stageColor(): string
    {
        return match ($this->stage) {
            'new' => '#6b7280',
            'contacted' => '#0891b2',
            'negotiating' => '#d97706',
            'won' => '#16a34a',
            'lost' => '#dc2626',
            default => '#6b7280',
        };
    }
}
