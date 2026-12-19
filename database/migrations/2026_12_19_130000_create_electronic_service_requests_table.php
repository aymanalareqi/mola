<?php

use App\Enums\ServiceRequestStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('electronic_service_requests', function (Blueprint $table): void {
            $table->id();
            $table->string('full_name', 150);
            $table->string('email');
            $table->string('phone', 32)->nullable();
            $table->string('subject', 180);
            $table->text('message');
            $table->string('status', 24)->default(ServiceRequestStatus::Received->value)->index();
            $table->string('locale', 5)->default('ar');
            $table->timestamps();
            $table->foreignId('electronic_service_id')->nullable()->constrained()->restrictOnDelete();
            $table->json('answers')->nullable();
        });

        Schema::create('service_request_replies', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('electronic_service_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('from_staff')->default(false);
            $table->text('message');
            $table->timestamps();
        });

        Schema::create('service_request_access_links', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('electronic_service_request_id')
                ->constrained(indexName: 'service_request_access_links_request_foreign')->cascadeOnDelete();
            $table->char('token_hash', 64)->unique();
            $table->timestamp('expires_at')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_request_access_links');
        Schema::dropIfExists('service_request_replies');
        Schema::dropIfExists('electronic_service_requests');
    }
};
