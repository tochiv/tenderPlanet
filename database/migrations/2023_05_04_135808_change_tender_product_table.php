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
            $table->string('unit')->nullable()->change();
            $table->string('quantity')->nullable()->change();
            $table->string('unit_price')->nullable()->change();
            $table->string('total_price')->nullable()->change();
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
            $table->string('unit')->nullable(false)->change();
            $table->string('quantity')->nullable(false)->change();
            $table->string('unit_price')->nullable(false)->change();
            $table->string('total_price')->nullable(false)->change();
        });
    }
};
