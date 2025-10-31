<?php

namespace App\Console\Commands;

use App\Models\Tender;
use Illuminate\Console\Command;
use App\Actions\Tender\UpdateStatusAction;
use App\Services\Tender\TenderStatusUpdateService;

class UpdateStatusCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'status:update';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(UpdateStatusAction $update, TenderStatusUpdateService $status)
    {
        $tenders = Tender::query()
            ->where('closed', '=', 1)
            ->where('cron_status', '=', 1)
            ->limit(10)
            ->pluck('number');

        foreach ($tenders as $tender) {
            $update->handle($tender, $status->get($tender));
        }



    }
}
