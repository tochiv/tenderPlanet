<?php

namespace App\Console\Commands;

use App\Actions\Product\InitCompanyProductAction;
use App\Actions\Product\InitProductGroupAction;
use App\Models\Setting;
use App\Models\Tender;
use App\Services\Tender\TenderUpdateSelectionsService;
use Illuminate\Console\Command;

class UpdateFeaturesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tender:feature';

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
        app(InitProductGroupAction::class)->init();
        app(InitCompanyProductAction::class)->init();

        $tenders = Tender::with('products.companyProducts')
            ->get();

        $setting = Setting::first();

        $tenders->each(function ($tender) use ($setting) {
            if ($tender->status_id == 3 || $tender->status_id == 1) {
                app(TenderUpdateSelectionsService::class)->updateSelections($tender, $setting);
                app(TenderUpdateSelectionsService::class)->updateStates($tender);
            }
        });
    }
}
