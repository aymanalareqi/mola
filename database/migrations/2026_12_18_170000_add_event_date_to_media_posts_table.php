<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('media_posts', function (Blueprint $table): void {
            $table->date('event_on')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('media_posts', function (Blueprint $table): void {
            $table->dropColumn('event_on');
        });
    }
};
