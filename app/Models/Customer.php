<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * پرونده مشتری (CRM).
 * owner_user_id: کاربر مسئول پیگیری این مشتری.
 */
class Customer extends Model
{
    protected $fillable = [
        'workspace_id',
        'group_id',
        'name',
        'company',
        'phone',
        'email',
        'address',
        'notes',
        'owner_user_id',
        'created_by',
    ];

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(CustomerGroup::class, 'group_id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(FinancialDocument::class)->orderByDesc('document_date');
    }

    public function opportunities(): HasMany
    {
        return $this->hasMany(SalesOpportunity::class)->orderByDesc('created_at');
    }

    /** وظیفه‌های مرتبط با این مشتری */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'customer_id');
    }

    /** مجموع مبلغ اسناد معوق (تسویه‌نشده) */
    public function unpaidAmount(): int
    {
        return (int) $this->documents()
            ->where('status', 'unsettled')
            ->sum('amount');
    }
}
