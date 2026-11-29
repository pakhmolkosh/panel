<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * اعلان‌ها — جدول استاندارد DatabaseNotification لاراول.
 * استفاده‌ها: انتساب وظیفه، منشن در وظیفه/گروه پروژه، آزادشدن وظیفهٔ
 * بعدی زنجیرهٔ گانت، منقضی‌شدن نظرسنجی و...
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
