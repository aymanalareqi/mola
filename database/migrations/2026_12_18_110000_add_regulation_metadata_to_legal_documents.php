<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('regulation_types', function (Blueprint $table): void {
            $table->id();
            $table->json('name');
            $table->timestamps();
        });

        Schema::table('legal_documents', function (Blueprint $table): void {
            $table->foreignId('regulation_type_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('implemented_law_id')->nullable()->constrained('legal_documents')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('legal_documents', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('implemented_law_id');
            $table->dropConstrainedForeignId('regulation_type_id');
        });

        Schema::dropIfExists('regulation_types');
    }
};
