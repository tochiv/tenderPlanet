<?php

namespace App\Services\Tender;

use App\Models\Setting;
use App\Models\Tender;

class TenderUpdateSelectionsService
{
    public function updateSelections(Tender $tender, Setting $setting): void
    {
        $tenderQuantity = 0;
        $totalNotEmptyQuantity = 0;
        $totalNotEmptyPrice = 0;
        $tenderPrice = $tender->price_plan;
        $filamentCount = 0;


        foreach ($tender->products as $product) {
            if ($product->pivot->company_product_id && (str_contains($product->code, '21.20.24.120') || str_contains($product->code, '32.50.50.190-00002444'))) {
                $tenderQuantity++;
                $totalNotEmptyPrice += (float)$product->pivot->total_price;
                $totalNotEmptyQuantity++;
                if ($product->pivot->quantity == 0) {
                    $filamentCount += 1;
                } else {
                    $filamentCount += $product->pivot->quantity;
                }

            }

        }

        if ($tenderQuantity != 0) {
            $pricePercent = ($totalNotEmptyQuantity * 100) / $tenderQuantity;
        } else {
            $pricePercent = 0;
        }

        $quantityPercent = ($totalNotEmptyPrice * 100) / $tenderPrice;

        if ($pricePercent >= $setting->price_tender_selection) {
            $tender->update([
                    'by_price_selection' => 1,
                    'from_total_price' => round($pricePercent, 2),
                    'count_filament' => $filamentCount
                ]
            );
        } else {
            $tender->update([
                    'by_price_selection' => 0,
                    'from_total_price' => round($pricePercent, 2),
                    'count_filament' => $filamentCount
                ]
            );
        }

        if ($quantityPercent >= $setting->quantity_tender_selection) {
            $tender->update([
                    'by_quantity_selection' => 1,
                    'from_total_quantity' => round($quantityPercent, 2),
                    'count_filament' => $filamentCount
                ]
            );
        } else {
            $tender->update([
                    'by_quantity_selection' => 0,
                    'from_total_quantity' => round($quantityPercent, 2),
                    'count_filament' => $filamentCount
                ]
            );
        }

    }

    public function updateStates(Tender $tender): void
    {
        if ($tender->by_price_selection == 1 && $tender->by_quantity_selection == 1) {
            $tender->update([
                'state_id' => 4,
                'status_id' => 1
            ]);
        } elseif ($tender->by_price_selection == 1) {
            $tender->update([
                'state_id' => 2,
                'status_id' => 1
            ]);
        } elseif ($tender->by_quantity_selection == 1) {
            $tender->update([
                'state_id' => 3,
                'status_id' => 1
            ]);
        } else {
            $tender->update([
                'state_id' => 1,
                'status_id' => 3
            ]);
        }
    }
}
