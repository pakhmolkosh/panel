<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * عضویت کاربرها در پروژه‌ها + نقش داخل پروژه.
 * - manager: مدیر پروژه (به گانت چارت دسترسی دارد و می‌تواند تنظیمات پروژه را عوض کند)
 * - member: عضو معمولی پروژه
 * مدیر/مالک میزکار به‌طور خودکار به همهٔ پروژه‌ها دسترسی مدیریتی دارد.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_user', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('role', ['manager', 'member'])->default('member');
            $table->timestamps();

            $table->unique(['project_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_user');
    }
};
