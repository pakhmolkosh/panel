<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * وابستگی وظیفه‌ها در گانت چارت — task_id وابسته به depends_on_task_id است
 * (تا کار اول تمام نشود، کار دوم شروع نمی‌شود).
 * وقتی وابسته‌ی «قبل» انجام شد، مسئول وظیفهٔ «بعد» اعلان می‌گیرد.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('task_dependencies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->cascadeOnDelete(); // وظیفهٔ وابسته
            $table->foreignId('depends_on_task_id')->constrained('tasks')->cascadeOnDelete(); // وظیفهٔ قبلی
            $table->timestamps();

            $table->unique(['task_id', 'depends_on_task_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_dependencies');
    }
};
