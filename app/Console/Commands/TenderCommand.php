<?php

namespace App\Console\Commands;

use App\Actions\Tender\TenderParseAction;
use App\Models\Client;
use App\Models\Tender;
use Illuminate\Console\Command;

class TenderCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tender:insert';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */

    public function handle(TenderParseAction $action)
    {
        $tenderList = Tender::where('status_id', '=', '2')
            ->where('cron_flag', '=', null)
            ->limit(10)
            ->get();

        foreach ($tenderList as $tender) {

            $tender->update([
                'cron_flag' => 0
            ]);

            if ($action->handle($tender->number) == false) {
                $tender->update([
                    'status_id' => 4
                ]);

                return;
            }

            if ($action->handle($tender->number) !== null && count($action->handle($tender->number)) == 1) {
                $tenderArr = $action->handle($tender->number);

                if (!is_bool($tenderArr)) {
                    $tender->update([
                        'price_plan' => $tenderArr[0]['PRICE_PLAN'],
                        'date_start' => $tenderArr[0]['DATES']['START'],
                        'date_end' => $tenderArr[0]['DATES']['END'],
                        'date_final' => $tenderArr[0]['DATES']['ITOG'],
                        'lot_id' => $tenderArr[0]['LOT_ID'],
                        'region' => $tenderArr[0]['REGION'],
                        'xml_id' => 0,
                        'status_id' => 5,
                        'cron_flag' => 0
                    ]);

                    $checkClient = Client::where('INN', '=', $tenderArr[0]['CLIENT']['INN'])
                        ->first();

                    if (is_null($checkClient)) {
                        Client::create([
                            'name' => $tenderArr[0]['CLIENT']['NAME'],
                            'short_name' => $tenderArr[0]['CLIENT']['NAME_SHORT'],
                            'INN' => $tenderArr[0]['CLIENT']['INN'],
                            'KPP' => $tenderArr[0]['CLIENT']['KPP'],
                            'OGRN' => $tenderArr[0]['CLIENT']['OGRN'],
                            'address' => $tenderArr[0]['CLIENT']['ADDRESS'],
                            'director_name' => $tenderArr[0]['CLIENT']['DIRECTOR_BY'],
                            'director_post' => $tenderArr[0]['CLIENT']['DIRECTOR_POST'],
                            'xml_id' => 0,
                        ]);

                        $lastClient = Client::latest()->first();

                        $tender->clients()->attach([$lastClient->id], ['main_client' => $tenderArr[0]['MAIN_CLIENT']]);
                    } else {
                        $tender->clients()->attach([$checkClient->id], ['main_client' => $tenderArr[0]['MAIN_CLIENT']]);
                    }

                    sleep(rand(1, 5));
                }

            } else {

                $clients = $action->handle($tender->number);
                $tender->update([
                    'price_plan' => $clients[0]['PRICE_PLAN'],
                    'date_start' => $clients[0]['DATES']['START'],
                    'date_end' => $clients[0]['DATES']['END'],
                    'date_final' => $clients[0]['DATES']['ITOG'],
                    'lot_id' => $clients[0]['LOT_ID'],
                    'region' => $clients[0]['REGION'],
                    'xml_id' => 0,
                    'status_id' => 5,
                    'cron_flag' => 0
                ]);

                foreach ($clients as $client) {

                    $checkClient = Client::where('INN', '=', $client['CLIENT']['INN'])
                        ->first();

                    if (is_null($checkClient)) {
                        Client::create([
                            'name' => $client['CLIENT']['NAME'],
                            'short_name' => $client['CLIENT']['NAME_SHORT'],
                            'INN' => $client['CLIENT']['INN'],
                            'KPP' => $client['CLIENT']['KPP'],
                            'OGRN' => $client['CLIENT']['OGRN'],
                            'address' => $client['CLIENT']['ADDRESS'],
                            'director_name' => $client['CLIENT']['DIRECTOR_BY'],
                            'director_post' => $client['CLIENT']['DIRECTOR_POST'],
                            'xml_id' => 0
                        ]);

                        $lastClient = Client::latest()->first();

                        $tender->clients()->attach([$lastClient->id], ['main_client' => $client['MAIN_CLIENT']]);
                    } else {
                        $tender->clients()->attach([$checkClient->id], ['main_client' => $client['MAIN_CLIENT']]);
                    }
                }

            }
        }

        return Command::SUCCESS;
    }
}
