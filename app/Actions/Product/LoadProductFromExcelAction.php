<?php

namespace App\Actions\Product;

use App\Services\Product\Parser\LoadProductFeatureService;
use App\Services\Product\Parser\LoadProductPriceService;

class LoadProductFromExcelAction
{
    protected LoadProductFeatureService $productFeatures;

    protected LoadProductPriceService $productPrices;

    public function __construct(
        LoadProductFeatureService $productFeatures,
        LoadProductPriceService   $productPrices
    )
    {
        $this->productFeatures = $productFeatures;
        $this->productPrices = $productPrices;
    }

    public function handle(string $tenderNumber)
    {
        $prices = $this->productPrices->loadPrices(trim($tenderNumber));
        $features = $this->productFeatures->loadFeatures(trim($tenderNumber));
        
        if ($prices == false || $features == false) {
            return false;
        }
        $features['prices'] = $prices;

        return $features;
    }
}
