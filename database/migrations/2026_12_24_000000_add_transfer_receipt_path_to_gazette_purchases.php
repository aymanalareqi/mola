<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gazette_purchases', function (Blueprint $table): void {
            $table->string('transfer_receipt_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('gazette_purchases', function (Blueprint $table): void {
            $table->dropColumn('transfer_receipt_path');
        });
    }
};
