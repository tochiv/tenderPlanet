<?php

namespace App\Console\Commands;

use App\Models\Currency;
use App\Models\ExchangeRate;
use Illuminate\Console\Command;

class CurrenciesCommand extends Command
{
//    protected $currencies = [
//        456,
//        ]
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:currencies';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = date('Y-m-d');

        $currencies = Currency::all();

        foreach ($currencies as $currency) {
            if ($currency->cur_id === 0) continue;

            $lastExchangeRate = ExchangeRate::where('cur_id', $currency->cur_id)->latest('date')->first();
            if ($lastExchangeRate) {
                $startDate = date('Y-m-d', strtotime($lastExchangeRate->date));
            } else {
                $startDate = date('2022-01-01');                                //start date here <-----
            }

            if ($startDate === $today) continue;

            $endFlag = 0;
            while (!$endFlag) {
                $endDate = date('Y-m-d', strtotime($startDate . '+365 days'));
                if ($endDate > $today) {
                    $endDate = $today;
                    $endFlag = 1;
                }

                $periodicity = $this->curlGetPeriodicity($currency->cur_id)->Cur_Periodicity;

                if (!$periodicity) {
                    $curlResult = $this->curlRequest($currency->cur_id, $startDate, $endDate);

                    if ($curlResult) {
//                    print json_encode($curlResult) . PHP_EOL;
                        foreach ($curlResult as $exchangeRate) {
                            //we have an array of cur objects
                            ExchangeRate::create([
                                'cur_id' => $exchangeRate->Cur_ID,
                                'date' => $exchangeRate->Date,
                                'value' => $exchangeRate->Cur_OfficialRate
                            ]);
                        }
                    }
                } else {
                    $period = new \DatePeriod(
                        new \DateTime($startDate),
                        new \DateInterval('P1D'),
                        new \DateTime($endDate),
                    );

                    $rates = [];

                    foreach ($period as $day) {
                        $curlResult = $this->curlMonthRequest($currency->cur_id, $day->format('Y-m-d'));
                        $date = new \DateTime($curlResult->Date);
                        ExchangeRate::create([
                            'cur_id' => $currency->cur_id,
                            'date' => $date->format('Y-m-d'),
                            'value' => $curlResult->Cur_OfficialRate
                        ]);
                    }
                }


                $startDate = date('Y-m-d', strtotime($endDate . '+1 day'));
            }
        }
    }

    function curlRequest($cur_id, $startDate, $endDate)
    {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 0);
        curl_setopt($curl, CURLOPT_TIMEOUT, 600); //timeout in seconds
//        print $cur_id . ' - ' . $startDate . ' : ' . $endDate . PHP_EOL;
        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.nbrb.by/ExRates/Rates/Dynamics/' .
                $cur_id . '?startDate=' . $startDate . '&endDate=' . $endDate,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30000,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        ));
        $response = json_decode(curl_exec($curl));
        $err = curl_error($curl);
        curl_close($curl);
        if (!$err && $response) return $response;
    }

    function curlGetPeriodicity($cur_id)
    {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 0);
        curl_setopt($curl, CURLOPT_TIMEOUT, 600); //timeout in seconds

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.nbrb.by/exrates/currencies/' . $cur_id,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30000,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        if (!$err && $response) return json_decode($response);
    }

    public function curlMonthRequest($cur_id, $date)
    {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, 0);
        curl_setopt($curl, CURLOPT_TIMEOUT, 600); //timeout in seconds

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://api.nbrb.by/exrates/rates/' . $cur_id . '?ondate=' . $date,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30000,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        ));
        $response = curl_exec($curl);
        $err = curl_error($curl);
        curl_close($curl);
        if (!$err && $response) return json_decode($response);
    }
}
