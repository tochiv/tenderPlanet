<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tender_product', function (Blueprint $table) {
            $table->string('unit', 255);
            $table->string('quantity', 255);
            $table->string('unit_price', 255);
            $table->string('total_price', 255);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tender_product', function (Blueprint $table) {
            $table->dropColumn('unit');
            $table->dropColumn('quantity');
            $table->dropColumn('unit_price');
            $table->dropColumn('total_price');
        });
    }
};
