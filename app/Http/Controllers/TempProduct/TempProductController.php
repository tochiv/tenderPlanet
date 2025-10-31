<?php

namespace App\Http\Controllers\TempProduct;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\TempProduct;
use App\Models\Tender;
use App\Models\TenderProduct;
use App\Models\TrashProduct;
use Illuminate\Http\Request;

class TempProductController extends Controller
{
    public function delete(TempProduct $tempProduct)
    {
        $trashProducts = TrashProduct::where('name', '=', $tempProduct->name)
            ->get();

        if (!count($trashProducts)) {
            TrashProduct::create([
                'name' => $tempProduct->name
            ]);
        }

        $tempProduct->delete();

        return redirect()->back();
    }

    public function claim(Tender $tender)
    {
        $tempProducts = TempProduct::where('tender_id', '=', $tender->id)
            ->get();

        foreach ($tempProducts as $tempProduct) {

            $product = Product::where('name', '=', $tempProduct['name'])
                ->first();

            if (!isset($product)) {

                Product::create([
                    'name' => $tempProduct['name']
                ]);

                $product = Product::where('name', '=', $tempProduct['name'])
                    ->first();

            }
            TenderProduct::create([
                'tender_id' => $tender->id,
                'product_id' => $product->id
            ]);
        }

        $tender->update([
            'status_id' => 1
        ]);

        return redirect()->back();
    }
}
