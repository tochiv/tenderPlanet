<?php

namespace App\Actions\Tender;

use App\Models\Tender;
use Carbon\Carbon;

class TenderGetNumbersForRemoveAction
{
    public function get(): array
    {
        $tenders = Tender::query()
            ->select('number')
            ->where('created_at', '<', Carbon::now()->addDays(-7))
            ->get();

        $numbers = [];

        foreach ($tenders as $tender) {
            $numbers[] = $tender['number'];
        }

        return $numbers;
    }
}