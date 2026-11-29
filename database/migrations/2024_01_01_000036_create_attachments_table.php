<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * پیوست وظیفه.
 * امنیت آپلود: نام فایل تصادفی (uuid)، ذخیره در storage/app/uploads
 * (خارج از public)، و دانلود فقط از طریق کنترلر با بررسی Policy.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('path', 255); // مسیر نسبی داخل دیسک local
            $table->string('original_name', 200);
            $table->unsignedBigInteger('size'); // بایت
            $table->string('mime', 100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attachments');
    }
};
