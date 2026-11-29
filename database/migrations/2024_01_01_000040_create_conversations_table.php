<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * گفتگوهای چت — دو نوع:
 * - private: چت شخصی بین دو نفر
 * - group: گروه گفتگو (و همچنین گروهِ خودکارِ هر پروژه، با project_id پر)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['private', 'group']);
            $table->string('name', 120)->nullable(); // فقط گروه‌ها نام دارند
            $table->foreignId('project_id')->nullable()->constrained()->cascadeOnDelete(); // گروه متصل به پروژه
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['workspace_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
