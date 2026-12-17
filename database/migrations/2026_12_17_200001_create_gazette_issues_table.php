<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gazette_issues', function (Blueprint $table): void {
            $table->id();
            $table->string('issue_number', 40);
            $table->string('slug')->unique();
            $table->json('title');
            $table->json('description')->nullable();
            $table->date('published_on')->nullable();
            $table->string('cover_path')->nullable();
            $table->string('pdf_path')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();

            $table->index(['is_active', 'published_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gazette_issues');
    }
};
