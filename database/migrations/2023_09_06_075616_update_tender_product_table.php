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
        Schema::table('tender_product', function (Blueprint $table) {
            $table->foreignId('company_product_id')
                ->nullable()
                ->default(null)
                ->references('id')
                ->on('company_products')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tender_product', function (Blueprint $table) {
            $table->dropForeign(['company_product_id']);
            $table->dropColumn('company_product_id');
        });
    }
};
