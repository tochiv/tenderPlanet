<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('closed_tender_products', function (Blueprint $table) {
            $table->string('start_price');
            $table->string('start_quantity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('closed_tender_products', function (Blueprint $table) {
            $table->dropColumn('start_price');
            $table->dropColumn('start_quantity');
        });
    }
};
