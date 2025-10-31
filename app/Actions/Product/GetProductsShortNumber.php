<?php

namespace App\Actions\Product;

use App\Services\Product\Parser\LoadProductFeatureService;
use App\Services\Product\Parser\LoadProductPriceService;
use DiDom\Document;

class GetProductsShortNumber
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

    public function init($number)
    {
        return $this->productFeatures->loadFeatures($number);
    }
}
