<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('treaty_categories', function (Blueprint $table): void {
            $table->id();
            $table->json('name');
            $table->timestamps();
        });

        Schema::create('treaty_types', function (Blueprint $table): void {
            $table->id();
            $table->json('name');
            $table->timestamps();
        });

        Schema::table('legal_documents', function (Blueprint $table): void {
            $table->foreignId('treaty_category_id')->nullable()->constrained('treaty_categories')->restrictOnDelete();
            $table->foreignId('treaty_type_id')->nullable()->constrained('treaty_types')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('legal_documents', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('treaty_type_id');
            $table->dropConstrainedForeignId('treaty_category_id');
        });

        Schema::dropIfExists('treaty_types');
        Schema::dropIfExists('treaty_categories');
    }
};
