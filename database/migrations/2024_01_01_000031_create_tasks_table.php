<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * وظیفه‌ها — پرجزئیات‌ترین جدول پروژه:
 *
 * status:  todo (انجام‌نشده) / doing (در حال انجام) / done (انجام‌شده)
 * priority: وزن یا اولویت — low / medium / high
 * recurring: none / daily / weekly / monthly (وظیفهٔ تکرارشونده)
 * start_date/due_date: بازهٔ زمانی که در گانت چارت رسم می‌شود
 * workspace_id هم عمداً تکرار شده (denormalize) تا سیاست‌های دسترسی
 * با یک JOIN بررسی شوند و کوئری‌های مانیتورینگ سبک بمانند.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignId('phase_id')->nullable()->constrained('gantt_phases')->nullOnDelete();
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->enum('status', ['todo', 'doing', 'done'])->default('todo');
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();
            $table->enum('recurring', ['none', 'daily', 'weekly', 'monthly'])->default('none');
            $table->unsignedBigInteger('customer_id')->nullable()->index(); // وظیفهٔ مرتبط با پرونده مشتری (CRM)
            $table->integer('sort')->default(0); // ترتیب داخل ستون کانبان
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['project_id', 'status']);
            $table->index('due_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
