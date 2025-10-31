<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('analytics_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('url');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('page_id');

            $table->foreign('user_id')
                ->references('id')
                ->on('users');
        });

        \Illuminate\Support\Facades\DB::table('analytics_templates')->insert([
            'name' => 'Топ 50 дорогих ХШМ',
            'url' => '?sort=-unit_price',
            'user_id' => null,
            'page_id' => 'products'
        ]);
        \Illuminate\Support\Facades\DB::table('analytics_templates')->insert([
            'name' => 'Топ 50 популярных ХШМ',
            'url' => '?sort=-quantity',
            'user_id' => null,
            'page_id' => 'products'
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('analytics_templates');
    }
};
