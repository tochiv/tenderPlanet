<?php

namespace App\Console\Commands;

use App\Actions\Tender\ShortTenderParseAction;
use App\Actions\Product\GetProductsShortNumber;
use App\Models\Client;
use App\Models\Feature;
use App\Models\Tender;
use Illuminate\Console\Command;
use App\Models\Lot;

class ShortTenderCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:short-tender-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(ShortTenderParseAction $action, GetProductsShortNumber $product)
    {
        $number = Tender::query()
            ->where('short_number', '=', 1)
            ->where('cron_flag', '=', 0)
            ->pluck('number')
            ->first();

        $lot = $action->handle($number);

        $features = $product->init($number);
        
        $tender = Tender::query()
            ->where('number', '=', $number)
            ->first();

        $lotId = Lot::insertGetId([
            'lot_name' => $lot['LOT'][0],
            'tender_id' => $tender['id'],
            'source_id' => 2
        ]);

        if (!is_bool($lot)) {
            $tender->update([
                'price_plan' => $lot[0]['PRICE_PLAN'],
                'date_start' => $lot[0]['DATES']['START'],
                'date_end' => $lot[0]['DATES']['END'],
                'date_final' => $lot[0]['DATES']['END'],
                'region' => $lot[0]['REGION'],
                'xml_id' => 0,
                'lot_id' => $lotId,
                'status_id' => 5,
                'cron_flag' => 1
            ]);

            $checkClient = Client::where('INN', '=', $lot[0]['CLIENT']['INN'])
                ->first();

            if (is_null($checkClient)) {
                Client::create([
                    'name' => $lot[0]['CLIENT']['NAME'],
                    'short_name' => $lot[0]['CLIENT']['NAME_SHORT'],
                    'INN' => $lot[0]['CLIENT']['INN'],
                    'KPP' => $lot[0]['CLIENT']['KPP'],
                    'OGRN' => $lot[0]['CLIENT']['OGRN'],
                    'address' => $lot[0]['CLIENT']['ADDRESS'],
                    'director_name' => $lot[0]['CLIENT']['DIRECTOR_BY'],
                    'director_post' => $lot[0]['CLIENT']['DIRECTOR_POST'],
                    'xml_id' => 0,
                ]);

                $lastClient = Client::latest()->first();

                $tender->clients()->attach([$lastClient->id], ['main_client' => $lot[0]['MAIN_CLIENT']]);
            } else {
                $tender->clients()->attach([$checkClient->id], ['main_client' => $lot[0]['MAIN_CLIENT']]);
            }
        }

        $lotId = Lot::insertGetId([
            'lot_name' => $lot['LOT'][0],
            'tender_id' => $tender['id'],
            'source_id' => 2
        ]);

        foreach ($features as $feature) {
            Feature::create([
                'tender_id' => $tender['id'],
                'product_id' => null,
                'lot_id' => $lotId,
                'feature' => $feature['feature']
            ]);
        }

        dd($lot);
    }
}
