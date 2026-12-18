<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agreement_categories', function (Blueprint $table): void {
            $table->id();
            $table->json('name');
            $table->timestamps();
        });

        Schema::create('agreement_types', function (Blueprint $table): void {
            $table->id();
            $table->json('name');
            $table->timestamps();
        });

        Schema::table('legal_documents', function (Blueprint $table): void {
            $table->foreignId('agreement_category_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('agreement_type_id')->nullable()->constrained()->restrictOnDelete();
            $table->unsignedSmallInteger('signed_year')->nullable();
            $table->json('subject')->nullable();
            $table->string('ratification_status')->nullable();
        });

        Schema::create('agreement_parties', function (Blueprint $table): void {
            $table->foreignId('legal_document_id')->constrained()->cascadeOnDelete();
            $table->foreignId('organization_id')->constrained()->restrictOnDelete();
            $table->primary(['legal_document_id', 'organization_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agreement_parties');

        Schema::table('legal_documents', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('agreement_type_id');
            $table->dropConstrainedForeignId('agreement_category_id');
            $table->dropColumn(['signed_year', 'subject', 'ratification_status']);
        });

        Schema::dropIfExists('agreement_types');
        Schema::dropIfExists('agreement_categories');
    }
};
