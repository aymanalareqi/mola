<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gazette_issues', function (Blueprint $table): void {
            $table->json('description_text')->nullable();
        });

        // The previous editor stored plain text in each language.
        DB::table('gazette_issues')->whereNotNull('description')->update(['description_text' => DB::raw('description')]);
    }

    public function down(): void
    {
        Schema::table('gazette_issues', function (Blueprint $table): void {
            $table->dropColumn('description_text');
        });
    }
};
