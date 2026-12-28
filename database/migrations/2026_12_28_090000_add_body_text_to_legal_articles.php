<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('legal_articles', function (Blueprint $table): void {
            $table->json('body_text')->nullable();
        });

        // Articles written before the rich editor already contain plain text in each locale.
        DB::table('legal_articles')->update(['body_text' => DB::raw('body')]);
    }

    public function down(): void
    {
        Schema::table('legal_articles', function (Blueprint $table): void {
            $table->dropColumn('body_text');
        });
    }
};
