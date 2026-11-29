<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * کاربران (اعضای میزکار).
 * - ورود با شماره موبایل + رمز عبور (بدون ایمیل — مطابق الگوی میزیتو).
 * - role: owner (مالک میزکار) / admin (مدیر) / member (عضو معمولی).
 * - کاربر با workspace_id خالی یعنی هنوز عضو هیچ میزکاری نشده.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 100);
            $table->string('mobile', 20)->unique(); // همیشه نرمال‌شده: 09xxxxxxxxx
            $table->string('password');
            $table->enum('role', ['owner', 'admin', 'member'])->default('member');
            $table->boolean('is_active')->default(true); // غیرفعال = اجازه ورود ندارد
            $table->string('avatar_color', 7)->default('#2563eb'); // رنگ آواتار دایره‌ای
            $table->string('job_title', 100)->nullable(); // سِمَت شغلی (اختیاری)
            $table->date('birth_date')->nullable(); // برای نمایش تولد در داشبورد
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('mobile')->primary(); // استاندارد لاراول email است؛ اینجا موبایل
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
