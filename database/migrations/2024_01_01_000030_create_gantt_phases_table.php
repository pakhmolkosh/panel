<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * فازهای گانت چارت — هر پروژه می‌تواند فازهای ترتیبی داشته باشد و وظیفه‌ها
 * زیر هر فاز قرار بگیرند. ترتیب نمایش با sort.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gantt_phases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('name', 120);
            $table->integer('sort')->default(0);
            $table->timestamps();

            $table->index(['project_id', 'sort']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gantt_phases');
    }
};
