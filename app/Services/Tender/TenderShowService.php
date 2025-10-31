<?php

namespace App\Services\Tender;

use App\Models\Tender;

class TenderShowService
{
    public function getTender(string $number, int $id): Tender
    {
        $tender = Tender::where('number', '=', $number)
            ->with('status', 'products.companyProducts', 'source', 'state', 'products.features', 'closedProducts')
            ->with('products', function ($q) use ($id) {
                $q->with('features', function ($q) use ($id) {
                    $q->where('tender_id', $id);
                });
            })
            ->with('clients', function ($query) {
                $query->orderBy('main_client', 'DESC');
            })
            ->first();

        if (is_null($tender)) {
            $tender = Tender::where('status_id', '=', '4')
                ->where('number', '=', $number)
                ->with('tempProducts', 'status', 'source', 'state', 'products.features', 'closedProducts')
                ->with('clients', function ($query) {
                    $query->orderBy('main_client', 'DESC');
                })
                ->first();
        }

        return $tender;
    }
}
