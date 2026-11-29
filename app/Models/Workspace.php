<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * میزکار — همان سازمان/تیم. همهٔ ماژول‌ها زیر یک میزکار جمع هستند.
 * تعدد میزکار پرهیز می‌شود (مطابق توصیهٔ میزیتو)؛ هر حساب یک میزکار دارد.
 */
class Workspace extends Model
{
    protected $fillable = [
        'name',
        'owner_id',
        'join_code',
        'color',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customer::class);
    }

    public function meetings(): HasMany
    {
        return $this->hasMany(Meeting::class);
    }

    public function labels(): HasMany
    {
        return $this->hasMany(Label::class);
    }

    public function customerGroups(): HasMany
    {
        return $this->hasMany(CustomerGroup::class);
    }

    /** کد دعوت تصادفی ۸ حرفی برای ورود اعضای جدید (احتیاطاً یونیک) */
    public static function generateJoinCode(): string
    {
        do {
            $code = strtoupper(bin2hex(random_bytes(4))); // 8 کاراکتر hex
        } while (static::where('join_code', $code)->exists());

        return $code;
    }
}
