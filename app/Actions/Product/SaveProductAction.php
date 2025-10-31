<?php

namespace App\Actions\Product;

use App\Models\Product;

class SaveProductAction
{
    public function save($products, $tender)
    {
        if (!is_bool($products)) {

            if (!empty($products)) {

//                foreach ($products as $product) {
//                    if (!array_key_exists('FEATURE', $product)) {
//                        return false;
//                        break;
//                    }
//                }


                foreach ($products as $product) {

                    $checkProduct = Product::query()
                        ->where('code', '=', trim($product['CODE']))
                        ->first();

                    if (is_null($checkProduct)) {

                        Product::insertOrIgnore([
                            'name' => mb_strimwidth(trim($product['NAIMENOVANIE']), 0, 240),
                            'code' => trim($product['CODE']),
                        ]);

                        $lastProduct = Product::query()->latest()->first();

                        $tender->products()->attach([$lastProduct->id], [
                            'unit' => $product['ED_IZM'],
                            'quantity' => (integer)$product['QUANTITY'],
                            'unit_price' => $product['PRICE_ED'],
                            'total_price' => $product['SUMMA'],
                            'feature' => $product['FEATURE'] ?? ''
                        ]);

                    } else {

                        $tender->products()->attach([$checkProduct->id], [
                            'unit' => $product['ED_IZM'],
                            'quantity' => (integer)$product['QUANTITY'],
                            'unit_price' => $product['PRICE_ED'],
                            'total_price' => $product['SUMMA'],
                            'feature' => $product['FEATURE'] ?? ''
                        ]);
                    }
                }
            }

        }
    }
}
