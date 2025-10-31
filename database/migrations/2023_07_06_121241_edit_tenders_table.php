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
        Schema::table('tenders', function (Blueprint $table) {
            $table->renameColumn('dealer', 'dealer_flag');
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->renameColumn('dealer', 'dealer_flag');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tenders', function (Blueprint $table) {
            $table->renameColumn('dealer_flag', 'dealer');
        });

        Schema::table('clients', function (Blueprint $table) {
            $table->renameColumn('dealer_flag', 'dealer');
        });
    }
};
