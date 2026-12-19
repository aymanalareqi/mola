<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gazette_issues', function (Blueprint $table): void {
            $table->decimal('price', 12, 2)->nullable();
            $table->char('currency_code', 3)->nullable();
        });

        Schema::create('payment_methods', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 60)->unique();
            $table->json('name');
            $table->json('instructions')->nullable();
            $table->boolean('is_active')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('gazette_purchases', function (Blueprint $table): void {
            $table->id();
            $table->uuid('reference')->unique();
            $table->foreignId('gazette_issue_id')->constrained()->restrictOnDelete();
            $table->foreignId('payment_method_id')->constrained()->restrictOnDelete();
            $table->string('buyer_name', 150);
            $table->string('buyer_email');
            $table->string('locale', 5);
            $table->string('issue_title');
            $table->string('payment_method_name', 120);
            $table->decimal('amount', 12, 2);
            $table->char('currency_code', 3);
            $table->string('transfer_reference', 100);
            $table->string('confirmed_transfer_reference', 100)->nullable();
            $table->string('status', 24)->default('pending')->index();
            $table->foreignId('reviewed_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('invoice_sent_at')->nullable();
            $table->timestamps();
            $table->unique(['payment_method_id', 'confirmed_transfer_reference'], 'gazette_confirmed_transfer_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gazette_purchases');
        Schema::dropIfExists('payment_methods');
        Schema::table('gazette_issues', function (Blueprint $table): void {
            $table->dropColumn(['price', 'currency_code']);
        });
    }
};
