<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_posts', function (Blueprint $table): void {
            $table->id();
            $table->string('type')->default('news');
            $table->string('slug')->unique();
            $table->json('title');
            $table->json('summary')->nullable();
            $table->json('body');
            $table->string('cover_path');
            $table->string('status')->default('draft');
            $table->dateTime('published_at')->nullable();
            $table->date('event_on')->nullable();
            $table->json('news_images')->nullable();
            $table->json('news_videos')->nullable();
            $table->timestamps();

            $table->index(['type', 'status', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_posts');
    }
};
