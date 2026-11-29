<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * سند مالی مشتری — مبلغ صحیح تومان.
 */
class FinancialDocument extends Model
{
    protected $fillable = [
        'workspace_id',
        'customer_id',
        'type',
        'amount',
        'status',
        'document_date',
        'description',
        'created_by',
    ];

    protected $casts = [
        'document_date' => 'date',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** برچسب فارسی نوع سند */
    public function typeLabel(): string
    {
        return match ($this->type) {
            'invoice' => 'فاکتور فروش',
            'payment' => 'پرداخت مشتری',
            'receipt' => 'رسید',
            default => 'سند دیگر',
        };
    }
}
