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
        Schema::create('analytics_fields', function (Blueprint $table) {
            $table->id();
            $table->string('page_id'); //page name probably is better idea
            $table->string('title');
            $table->enum('type', ['date', 'string', 'number', 'system', 'id', 'foreign', 'currency_number']);
            $table->string('property');
            $table->boolean('for_opened');
            $table->boolean('for_closed');
            $table->string('alias');
        });

        require_once 'app/Http/Controllers/Analytics/fields/products.php';
        require_once 'app/Http/Controllers/Analytics/fields/tenders.php';
        require_once 'app/Http/Controllers/Analytics/fields/clients.php';
        require_once 'app/Http/Controllers/Analytics/fields/winners.php';

        $pages = [
            [
                'page_id' => 'tenders',
                'fields' => $tendersFields
            ],
            [
                'page_id' => 'products',
                'fields' => $productsFields,
            ],
            [
                'page_id' => 'clients',
                'fields' => $clientsFields,
            ],
            [
                'page_id' => 'winners',
                'fields' => $winnersFields
            ]
        ];

        foreach ($pages as $page) {
            foreach ($page['fields'] as $row) {
                if (count($row)) {
                    $for_opened = $row['for_opened'] ?? true;
                    $for_closed = $row['for_closed'] ?? true;

                    \App\Models\AnalyticsFields::create([
                        'page_id' => $page['page_id'],
                        'title' => $row['title'],
                        'type' => $row['type'],
                        'property' => $row['property'],

                        'for_opened' => $for_opened,
                        'for_closed' => $for_closed,
                        'alias' => $row['alias']
                    ])->save();
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('analytics_fields');
    }
};
