<?php

namespace App\Console\Commands;

use App\Actions\Tender\TenderGetNumbersForRemoveAction;
use Illuminate\Console\Command;

class RemoveOldFilesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenders:remove';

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
        $numbers = app(TenderGetNumbersForRemoveAction::class)->get();
        
        foreach ($numbers as $number) {
            if (file_exists(storage_path() . '/app/tenders/' . $number)) {
                rmRec(storage_path() . '/app/tenders/' . $number);
            }
        }
    }
}
