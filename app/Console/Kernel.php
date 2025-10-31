<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     *
     * @param \Illuminate\Console\Scheduling\Schedule $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
//        $schedule->command('tender:insert')->everyFiveMinutes();
//        $schedule->command('product:parse')->everyMinute();
//        $schedule->command('tender:feature')->everyTenMinutes();
//        $schedule->command('tender:get')->cron('0 */8 * * *');
//        $schedule->command('tenders:remove')->weekly();
//        $schedule->command('tender:close')->everyFiveMinutes();
        $schedule->command('app:currencies')->everyFiveMinutes();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
