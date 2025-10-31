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
        Schema::table('tenders', function (Blueprint $table) {
            $table->renameColumn('from_total_price', 'from_total_price_plan');
            $table->string('filament_price_fact')->default(null)->nullable();
            $table->string('footberg_price_plan')->default(null)->nullable();
            $table->string('not_footberg_price_plan')->default(null)->nullable();
            $table->renameColumn('count_filament', 'filament_count_plan');
            $table->string('filament_unit_count_plan')->default(null)->nullable();
            $table->string('total_count_plan')->default(null)->nullable();
            $table->renameColumn('from_total_quantity', 'from_total_quantity_plan');
            $table->string('footberg_filament_count_plan')->default(null)->nullable();
            $table->string('not_footberg_filament_count_plan')->default(null)->nullable();
            $table->renameColumn('fact_price', 'price_fact');
            $table->string('from_total_price_fact')->default(null)->nullable();
            $table->string('footberg_price_fact')->default(null)->nullable();
            $table->string('not_footberg_price_fact')->default(null)->nullable();
            $table->string('BYN_price_fact')->default(null)->nullable();
            $table->integer('quantity_fact')->default(null)->nullable();
            $table->integer('quantity_plan')->default(null)->nullable();
            $table->string('unit_quantity_fact')->default(null)->nullable();
            $table->string('unit_quantity_plan')->default(null)->nullable();
            $table->decimal('unit_price_plan')->default(null)->nullable(); //may not be needed
            $table->decimal('unit_price_fact')->default(null)->nullable(); //same. i probbly f up
            $table->string('total_quantity_fact')->default(null)->nullable();
            $table->string('from_total_quantity_fact')->default(null)->nullable();
            $table->string('footberg_filament_count_fact')->default(null)->nullable();
            $table->string('not_footberg_filament_count_fact')->default(null)->nullable();
            $table->string('BYN_filament_count_fact')->default(null)->nullable();
            $table->string('status_result')->default(null)->nullable();

            $table->foreignId('main_client_id')->default(null)->nullable()
                ->references('id')
                ->on('clients');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    }
};
