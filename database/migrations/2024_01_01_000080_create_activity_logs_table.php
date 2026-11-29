<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * سابقهٔ تغییرات (Activity Log) — هر تغییر مهم وظیفه/پروژه اینجا ثبت
 * می‌شود و در جزئیات وظیفه با عنوان «سابقه تغییرات» نمایش داده می‌شود.
 * فقط created_at لازم است؛ لاگ هرگز آپدیت نمی‌شود (immutable).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('subject_type', 60)->nullable(); // مثلا Task یا Project
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('action', 60); // created / status_changed / assigned / ...
            $table->string('description', 255);
            $table->timestamp('created_at')->nullable();

            $table->index(['subject_type', 'subject_id']);
            $table->index(['workspace_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
