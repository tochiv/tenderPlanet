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
        Schema::table('products', function (Blueprint $table) {
            $table->removeColumn('unit');
            $table->removeColumn('quantity');
            $table->removeColumn('unit_price');
            $table->removeColumn('total_price');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('unit');
            $table->string('quantity');
            $table->string('unit_price');
            $table->string('total_price');
        });
    }
};
