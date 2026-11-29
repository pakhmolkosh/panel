<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * پیام‌ها.
 * type: text / file (فایل، تصویر، ویس) / poll (پیام حامل نظرسنجی)
 * فایل‌ها مثل پیوست وظیفه خارج از public و از مسیر کنترلر سرو می‌شوند.
 * ایندکس ترکیبی (conversation_id, id) برای polling سریع «پیام‌های بعد از id».
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['text', 'file', 'poll'])->default('text');
            $table->text('body')->nullable();
            $table->string('file_path', 255)->nullable();
            $table->string('file_name', 200)->nullable();
            $table->unsignedBigInteger('file_size')->nullable();
            $table->string('file_mime', 100)->nullable();
            $table->foreignId('poll_id')->nullable()->constrained('polls')->nullOnDelete();
            $table->timestamps();

            $table->index(['conversation_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
