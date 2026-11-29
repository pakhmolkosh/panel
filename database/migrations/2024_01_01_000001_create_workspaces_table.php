<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * میزکار (Workspace): همان سازمان/شرکت/تیم است.
 * هر کاربر عضو یک میزکار است و همهٔ داده‌ها (پروژه، چت، CRM و...)
 * به میزکار گره خورده‌اند.
 *
 * نکته: owner_id بدون کلید خارجی تعریف شده چون کاربرها بعد از میزکار
 * ساخته می‌شوند (مرجع دایره‌ای users ↔ workspaces)؛ سازگاری در سطح اپلیکیشن
 * توسط مدل‌ها تضمین می‌شود.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workspaces', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->unsignedBigInteger('owner_id')->nullable()->index();
            $table->string('join_code', 12)->nullable()->unique(); // کد دعوت عضو جدید
            $table->string('color', 7)->default('#2563eb'); // رنگ هویتی میزکار
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workspaces');
    }
};
