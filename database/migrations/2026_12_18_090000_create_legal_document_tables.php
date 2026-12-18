<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('legal_documents', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->json('title');
            $table->json('summary')->nullable();
            $table->string('pdf_path')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        Schema::create('legal_sections', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('legal_document_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('number');
            $table->json('title');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['legal_document_id', 'sort_order']);
        });

        Schema::create('legal_articles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('legal_section_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('number');
            $table->json('title')->nullable();
            $table->json('body');
            $table->timestamps();
            $table->index(['legal_section_id', 'number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('legal_articles');
        Schema::dropIfExists('legal_sections');
        Schema::dropIfExists('legal_documents');
    }
};
