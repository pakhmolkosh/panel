<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * اسناد مالی مشتری.
 * type: invoice (فاکتور فروش) / payment (پرداخت مشتری) / receipt (رسید) / other
 * status: settled (تسویه‌شده) / unsettled (معوق) — «درآمد معوقهٔ» داشبورد
 * مدیر از مجموع unsettled ها محاسبه می‌شود.
 * مبلغ به‌صورت عدد صحیح تومان (بدون اعشار) ذخیره می‌شود.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['invoice', 'payment', 'receipt', 'other'])->default('invoice');
            $table->unsignedBigInteger('amount');
            $table->enum('status', ['settled', 'unsettled'])->default('unsettled');
            $table->date('document_date')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['workspace_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_documents');
    }
};
