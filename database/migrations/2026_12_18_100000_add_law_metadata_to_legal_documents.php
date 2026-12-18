<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('law_categories', function (Blueprint $table): void {
            $table->id();
            $table->json('name');
            $table->timestamps();
        });

        Schema::create('organizations', function (Blueprint $table): void {
            $table->id();
            $table->json('name');
            $table->timestamps();
        });

        Schema::table('legal_documents', function (Blueprint $table): void {
            $table->foreignId('law_category_id')->nullable()->constrained()->restrictOnDelete();
            $table->string('document_number', 32)->nullable();
            $table->unsignedSmallInteger('issued_year')->nullable();
            $table->foreignId('issuing_organization_id')->nullable()->constrained('organizations')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('legal_documents', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('issuing_organization_id');
            $table->dropConstrainedForeignId('law_category_id');
            $table->dropColumn(['document_number', 'issued_year']);
        });

        Schema::dropIfExists('organizations');
        Schema::dropIfExists('law_categories');
    }
};
