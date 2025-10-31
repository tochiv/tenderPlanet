<?php

namespace App\Services\Tender;

use App\Models\Tender;
use Illuminate\Http\Request;

class TenderFilterService
{
    public function filter(Request $request, string $number): Tender
    {
        if ($request->related == 1) {
            $tender = Tender::where('number', '=', $number)
                ->with('products', fn($q) => $q->where('company_product_id', '!=', null))
                ->with('status', 'clients', 'source', 'state')
                ->first();
        } elseif ($request->unrelated == 1) {
            $tender = Tender::where('number', '=', $number)
                ->with('products', fn($q) => $q->where('company_product_id', '=', null))
                ->with('status', 'clients', 'source', 'state')
                ->first();
        } else {
            $tender = Tender::where('number', '=', $number)
                ->with('status', 'clients', 'source', 'state')
                ->first();
        }

        return $tender;
    }
}
