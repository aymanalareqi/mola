<?php

use App\Enums\ConsultationStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultation_requests', function (Blueprint $table): void {
            $table->id();
            $table->string('full_name', 150);
            $table->string('email');
            $table->string('phone', 32)->nullable();
            $table->string('subject', 180);
            $table->text('message');
            $table->string('status', 24)->default(ConsultationStatus::Received->value)->index();
            $table->string('locale', 5)->default('ar');
            $table->timestamps();
        });

        Schema::create('consultation_replies', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('consultation_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained()->nullOnDelete();
            $table->boolean('from_staff')->default(false);
            $table->text('message');
            $table->timestamps();
        });

        Schema::create('consultation_access_links', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('consultation_request_id')->constrained()->cascadeOnDelete();
            $table->char('token_hash', 64)->unique();
            $table->timestamp('expires_at')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultation_access_links');
        Schema::dropIfExists('consultation_replies');
        Schema::dropIfExists('consultation_requests');
    }
};
