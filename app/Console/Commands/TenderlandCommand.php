<?php

namespace App\Console\Commands;

use App\Models\Tender;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class TenderlandCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tender:get';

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
        $exportId = Http::get('v2.tenderland.ru/Api/v1/Export/Create?autosearchId=116332&apiKey=92a3a5e9-910c-4742-a63f-8eb447620493&exportViewId=4506')['Id'];
        $tenders = Http::get('v2.tenderland.ru/Api/v1/Export/Get?exportId='. $exportId .'&apiKey=92a3a5e9-910c-4742-a63f-8eb447620493');
        $numbers = [];

        foreach ($tenders['items'] as $tender) {
            if (intval($tender['tender']['regNumber'])) {
                $numbers[] = $tender['tender']['regNumber'];
            }
        }

        foreach ($numbers as $number) {
            Tender::insertOrIgnore([
                'number' => $number,
                'status_id' => 2,
                'state_id' => 1,
                'portal_status' => 'В работе',
                'source_id' => (mb_strlen($number) > 15) ? 1 : 2,
                'created_at' => Carbon::now(),
                'short_number' => (mb_strlen($number) < 15) ? 1 : 0
            ]);
        }
    }
}
