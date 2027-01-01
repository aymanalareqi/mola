<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gazette_purchases', function (Blueprint $table) {
            $table->string('transfer_reference', 100)->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('gazette_purchases')->whereNull('transfer_reference')->update(['transfer_reference' => '']);

        Schema::table('gazette_purchases', function (Blueprint $table) {
            $table->string('transfer_reference', 100)->nullable(false)->change();
        });
    }
};
