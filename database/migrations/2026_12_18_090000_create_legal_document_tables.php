<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organizations', function (Blueprint $table): void {
            $table->id();
            $table->json('name');
            $table->timestamps();
        });

        foreach (['legislation_categories', 'legislation_document_types'] as $lookupTable) {
            Schema::create($lookupTable, function (Blueprint $table): void {
                $table->id();
                $table->string('catalog', 24)->index();
                $table->json('name');
                $table->timestamps();
                $table->unique(['id', 'catalog']);
            });
        }

        Schema::create('legal_documents', function (Blueprint $table): void {
            $table->id();
            $table->string('slug')->unique();
            $table->json('title');
            $table->json('summary')->nullable();
            $table->string('pdf_path')->nullable();
            $table->boolean('published')->default(false);
            $table->string('catalog', 24)->nullable()->index();
            $table->foreignId('category_id')->nullable()->constrained('legislation_categories')->restrictOnDelete();
            $table->foreignId('document_type_id')->nullable()->constrained('legislation_document_types')->restrictOnDelete();
            $table->string('document_number', 32)->nullable();
            $table->unsignedSmallInteger('issued_year')->nullable();
            $table->foreignId('issuing_organization_id')->nullable()->constrained('organizations')->restrictOnDelete();
            $table->foreignId('implemented_law_id')->nullable()->constrained('legal_documents')->nullOnDelete();
            $table->unsignedSmallInteger('signed_year')->nullable();
            $table->json('subject')->nullable();
            $table->string('ratification_status')->nullable();
            $table->timestamps();
            $table->foreign(['category_id', 'catalog'])->references(['id', 'catalog'])->on('legislation_categories')->restrictOnDelete();
            $table->foreign(['document_type_id', 'catalog'])->references(['id', 'catalog'])->on('legislation_document_types')->restrictOnDelete();
        });

        Schema::create('agreement_parties', function (Blueprint $table): void {
            $table->foreignId('legal_document_id')->constrained()->cascadeOnDelete();
            $table->foreignId('organization_id')->constrained()->restrictOnDelete();
            $table->primary(['legal_document_id', 'organization_id']);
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
        Schema::dropIfExists('agreement_parties');
        Schema::dropIfExists('legal_documents');
        Schema::dropIfExists('legislation_document_types');
        Schema::dropIfExists('legislation_categories');
        Schema::dropIfExists('organizations');
    }
};
