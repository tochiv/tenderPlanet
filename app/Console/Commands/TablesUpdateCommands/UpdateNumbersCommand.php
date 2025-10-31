<?php

namespace App\Console\Commands\TablesUpdateCommands;

use App\Models\ClosedTenderProducts;
use App\Models\Currency;
use App\Models\ExchangeRate;
use App\Models\Tender;
use App\Models\TenderProduct;
use Illuminate\Console\Command;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UpdateNumbersCommand extends Command
{
    protected $doubleColumns = [
        'Tender' => [
            'from_total_price_plan',
            'from_total_quantity_plan',
            'price_fact',
        ],
        'TenderProduct' => [
            'unit_price',
            'total_price',
        ],
        'ClosedTenderProducts' => [
            'unit_price',
            'total_price',
        ]
    ];

    protected $intColumns = [
        'TenderProduct' => [
            'quantity'
        ],
        'ClosedTenderProducts' => [
            'quantity'
        ],
    ];

    protected $dateTimeColumns = [
        'Tender' => [
            'date_start',
            'date_end',
            'date_final',
        ]
    ];

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'table.update:numbers';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update table numbers from strings to decimals';

    /**
     * Execute the console command.
     */
    public function handle()
    {
//        $this->calculateClosedTenderProductsWithSingleItem();
//        $this->calculateTenderProductsWithSingleItem();

        $this->processDoubleColumns();
        $this->processDateTimeColumns();
        $this->processIntColumns();
    }

    public function processDateTimeColumns()
    {
        $types = [];
        foreach ($this->dateTimeColumns as $name => $columns) {
            $modelName = '\\App\\Models\\' . $name;
            $model = new $modelName();

            foreach ($columns as $column) {
                $type = DB::connection()->getDoctrineColumn($model->getTable(), $column)->getType()->getName();
                $types[] = $type;
                if ($type === 'string' || $type === 'text') {
                    foreach ($model->cursor() as $item) {
                        if ($item->$column) {
                            $item->$column = formatDate($item->$column);
                            $item->save();
                        }
                    }
                }
            }
        }
    }

    public function processDoubleColumns()
    {
        ini_set('memory_limit', '2048M');
        foreach ($this->doubleColumns as $name => $columns) {
            $modelName = '\\App\\Models\\' . $name;
            $model = new $modelName();

            foreach ($columns as $column) {
                $type = DB::connection()->getDoctrineColumn($model->getTable(), $column)->getType()->getName();

                print $type . PHP_EOL;

                if ($type === 'string') {
                    foreach ($model->cursor() as $item) {
                        if ($item->$column == '') {
                            $item->$column = 0;
                        } else {
                            $item->$column = str_replace(',', '.', $item->$column);
                            $item->$column = str_replace(' ', '', $item->$column);
                        }
                        $item->save();
                    }
                }
            }
        }
    }

    public function processIntColumns()
    {
        foreach ($this->intColumns as $name => $columns) {
            $modelName = '\\App\\Models\\' . $name;
            $model = new $modelName();

            foreach ($columns as $column) {
                $type = DB::connection()->getDoctrineColumn($model->getTable(), $column)->getType()->getName();

                if ($type === 'string') {
                    foreach ($model->cursor() as $item) {
                        $item->$column = str_replace(' ', '', $item->$column);
                        $item->$column = preg_replace('/\xc2\xa0/', '', $item->$column);
                        $item->save();
                    }
                }
            }
        }
    }


    function calculateClosedTenderProductsWithSingleItem()
    {
        $products = ClosedTenderProducts::where('quantity', '=', 1)->get();
        foreach ($products as $product) {
            $product->total_price = $product->unit_price;
            $product->save();
        }
    }

    function calculateTenderProductsWithSingleItem()
    {
        $products = TenderProduct::where('quantity', '=', 1)->get();
        foreach ($products as $product) {
            $product->total_price = $product->unit_price;
            $product->save();
        }
    }
}
