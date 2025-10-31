<?php

namespace App\Console\Commands;

use App\Models\Client;
use App\Models\Tender;
use App\Models\ClosedTenderProducts;
use Carbon\Carbon;
use DiDom\Document;
use Illuminate\Console\Command;
use App\Actions\Tender\ParseClosedTenderAction;
use App\Actions\Client\GetClientByInnAction;

class CloseTenderCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tender:close';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(ParseClosedTenderAction $closedTender, GetClientByInnAction $clientAction)
    {
        $date = Carbon::now()->startOfMonth()->subMonths(2);

        $tender = Tender::query()
            ->whereDate('created_at', '>', $date)
            ->where('status_id', '=', 1)
            ->where('short_number', '!=', 1)
            ->where('winner_id', '=', null)
            ->where('cron_winner', '=', 0)
//            ->limit(3)
            ->first();

        $result = $closedTender->parse($tender->number);

        $factPrice = $result['FACT_PRICE'];

        if ($result) {
            $checkWinner = Client::query()->where('INN', '=', $result['INN'])->first();

            if (is_null($checkWinner)) {
                $winner = $clientAction->getClient($result['INN']);

                Client::query()
                    ->insertOrIgnore([
                        'name' => $winner['CLIENT']['NAME'],
                        'short_name' => $winner['CLIENT']['NAME_SHORT'],
                        'INN' => $winner['CLIENT']['INN'],
                        'KPP' => $winner['CLIENT']['KPP'],
                        'OGRN' => $winner['CLIENT']['OGRN'],
                        'address' => $winner['CLIENT']['ADDRESS'],
                        'director_name' => $winner['CLIENT']['DIRECTOR_BY'],
                        'director_post' => $winner['CLIENT']['DIRECTOR_POST'],
                        'xml_id' => 0
                    ]);
            }

            $winner = Client::query()
                ->where('INN', '=', $result['INN'])
                ->first();

            unset($result['INN']);
            unset($result['FACT_PRICE']);

            foreach (array_slice($result, 1) as $product) {
                ClosedTenderProducts::create([
                    'name' => $product['NAME'],
                    'tender_id' => $tender->id,
                    'type' => $product['TYPE'],
                    'code' => $product['KTRU'],
                    'quantity' => (floatval($product['QUANTITY']) != 0) ? $product['QUANTITY'] : 1,
                    'feature' => $product['FEATURE'],
                    'unit_price' => $product['UNIT_PRICE'],
                    'total_price' => $product['PRICE']
                ]);

            }

            $tender->update([
                'closed' => 1,
                'winner_id' => $winner->id,
                'cron_winner' => 1,
                'status_id' => 6,
                'fact_price' => $factPrice
            ]);

            dd($tender->number);
        } else {
            $tender->update([
                'cron_winner' => 1
            ]);

            dd(1111);
        }
    }
}
