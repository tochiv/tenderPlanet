<?php

namespace App\Actions\Tender;

use App\Models\Tender;

class UpdateStatusAction
{
    public function handle(string $number, string $status)
    {
        if ($status == 'Исполнение прекращено' || $status == 'Исполнение завершено') {
            Tender::where('number', '=', $number)
                ->update([
                    'portal_status' => $status,
                    'ended' => 1,
                    'cron_status' => 1
                ]);
        } else {
            Tender::where('number', '=', $number)
                ->update([
                    'portal_status' => $status,
                    'cron_status' => 1
                ]);
        }
    }
}
