<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('legal_documents', function (Blueprint $table) {
            $table->date('issued_on')->nullable();
            $table->json('decision_text')->nullable();
            $table->string('source_url', 2048)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('legal_documents', function (Blueprint $table) {
            $table->dropColumn(['issued_on', 'decision_text', 'source_url']);
        });
    }
};
