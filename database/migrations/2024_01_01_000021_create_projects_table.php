<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * پروژه‌ها — قلب پنل. هر پروژه ۵ سربرگ دارد:
 * وظایف (لیست)، بورد (کانبان)، تقویم، گانت چارت و گروه پروژه (چت).
 * status: active / archived (آرشیو = حذف نرم).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->string('color', 7)->default('#2563eb'); // رنگ نوار پروژه در لیست
            $table->enum('status', ['active', 'archived'])->default('active');
            $table->date('deadline')->nullable(); // مهلت کل پروژه
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['workspace_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
