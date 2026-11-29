<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * فرصت‌های فروش.
 * stage: new (جدید) / contacted (تماس گرفته‌شده) / negotiating (در مذاکره)
 *        won (برد) / lost (باخت)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sales_opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->string('title', 150);
            $table->unsignedBigInteger('amount')->nullable();
            $table->enum('stage', ['new', 'contacted', 'negotiating', 'won', 'lost'])->default('new');
            $table->date('expected_close_date')->nullable();
            $table->text('description')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['workspace_id', 'stage']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sales_opportunities');
    }
};
