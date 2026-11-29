<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * چک‌لیست وظیفه — ردیف‌های تیک‌زدنی زیر جزئیات وظیفه.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('checklist_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->cascadeOnDelete();
            $table->string('text', 200);
            $table->boolean('is_done')->default(false);
            $table->integer('sort')->default(0);
            $table->timestamps();

            $table->index(['task_id', 'sort']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('checklist_items');
    }
};
