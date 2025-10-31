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
        Schema::create('closed_tender_products', function (Blueprint $table) {
            $table->id();
            $table->text('name');
            $table->foreignId('tender_id')->constrained()->onDelete('cascade');
            $table->string('type');
            $table->text('code');
            $table->string('quantity');
            $table->text('feature');
            $table->string('unit_price');
            $table->string('total_price');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('closed_tenders');
    }
};
