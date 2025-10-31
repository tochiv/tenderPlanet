<?php

namespace App\Console\Commands;

use App\Actions\Tender\ProductParseAction;
use App\Models\Feature;
use App\Models\Product;
use App\Models\Tender;
use App\Models\TenderProduct;
use Illuminate\Console\Command;
use App\Actions\Product\LoadProductFromExcelAction;
use App\Actions\Product\SaveProductAction;

class ProductCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'product:parse';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(ProductParseAction $action, LoadProductFromExcelAction $load, SaveProductAction $save)
    {
        $tenders = Tender::query()
            ->where('status_id', '=', 5)
            ->where('cron_flag', '=', 0)
            ->limit(10)
            ->get();


        foreach ($tenders as $tender) {

            $products = $action->handle($tender['number'], $tender['lot_id']);

//            $siteFeatures = [];
//
//            foreach ($products as $product) {
//                if (array_key_exists('FEATURE', $product)) {
//                    $siteFeatures[] = $product['FEATURE'];
//                }
//            }
//
//            dd(empty($siteFeatures));

//            if (empty($siteFeatures)) {
//                $tender->update([
//                    'status_id' => 4
//                ]);
//
//                return;
//            }

            $features = $load->handle($tender->number);

            if ($features == false) {

                $save->save($products, $tender);

                $tender->update([
                    'status_id' => 3
                ]);

                return;

            } else {

                $productPrices = [];

                foreach ($products as $product) {
                    $productPrices[] = $product['SUMMA'];
                }

                foreach ($features['prices'] as $pricesKey => $prices) {
                    foreach ($prices as $key => $price) {
                        if (floatval($price) == 0 || strlen($price) < 3)
                            unset($features['prices'][$pricesKey][$key]);
                    }
                }

                foreach ($features['prices'] as $pricesKey => $prices) {
                    foreach ($prices as $key => $price) {
                        $features['prices'][$pricesKey][$key] = str_replace('.', ',', $price);
                    }
                }

                foreach ($features['prices'] as $pricesKey => $prices) {
                    foreach ($prices as $key => $price) {
                        if (substr_count($price, ",") >= 2) {
                            $features['prices'][$pricesKey][$key] = str_replace_once(',', '', $price);
                        }
                    }
                }

                foreach ($features['prices'] as $pricesKey => $prices) {
                    foreach ($prices as $key => $price) {
                        if (substr_count($price, ",") >= 2) {
                            $features['prices'][$pricesKey][$key] = str_replace_once(',', '', $price);
                        }
                    }
                }

                foreach ($features['prices'] as $pricesKey => $prices) {
                    foreach ($prices as $key => $price) {
                        $features['prices'][$pricesKey][$key] = str_replace(' ', '', $price);
                    }
                }

                foreach ($features['prices'] as $pricesKey => $prices) {
                    foreach ($prices as $key => $price) {
                        if (str_contains($price, ',') && strlen(explode(',', $price)[1]) > 2) {
                            $features['prices'][$pricesKey][$key] = substr($price, 0, -2);
                        }
                    }
                }

                foreach ($features['prices'] as $pricesKey => $prices) {
                    foreach ($prices as $key => $price) {
                        if (array_key_exists(1, explode(',', $price))) {
                            if (strlen(explode(',', $price)[1]) == 1) {
                                $features['prices'][$pricesKey][$key] = $price . 0;
                            }
                        }
                    }
                }


                foreach ($features['prices'] as $pricesKey => $prices) {
                    foreach ($prices as $key => $price) {
                        if (strlen($price) >= 3 && !str_contains($price, ',')) {
                            $features['prices'][$pricesKey][$key] = $price . ',00';
                        }
                    }
                }

                $keyValue = 0;

                foreach ($features['prices'] as $pricesKey => $prices) {
                    foreach (array_reverse($prices, true) as $key => $price) {
                        foreach ($productPrices as $productPriceKey => $productPrice) {
                            if ($productPrice == $price) {
                                $keyValue = $key;
                                break;
                            }
                        }
                        if ($keyValue != 0) {
                            break;
                        }
                    }
                    if ($keyValue != 0) {
                        break;
                    }
                }

                $pricesArray = [];

                foreach ($features['prices'] as $prices) {
                    foreach ($prices as $key => $price) {
                        if ($key == $keyValue) {
                            $pricesArray[] = $price;
                        }
                    }
                }

                foreach ($pricesArray as $priceKey => $price) {
                    if (strlen($price) <= 2) {
                        unset($pricesArray[$priceKey]);
                    }
                }

                foreach ($pricesArray as $key => $price) {
                    if (array_key_exists(1, explode(',', $price))) {
                        if (strlen(explode(',', $price)[1]) == 1) {
                            $pricesArray[$key] = $price . 0;
                        }
                    }
                }


                $resultPrices = [];

                foreach ($pricesArray as $key => $price) {
                    foreach ($productPrices as $productPrice) {
                        if ($price == $productPrice) {
                            $resultPrices[] = $price;
                            break;
                        }
                    }
                }
                
                unset($features['prices']);

                if (count($products) != count($resultPrices) || empty($resultPrices) || count($features) != count($resultPrices)) {
                    $save->save($products, $tender);

                    $tender->update([
                        'status_id' => 3
                    ]);

                    return;
                } else {
                    if (!empty($products)) {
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
                                    'feature' => ''
                                ]);

                            } else {

                                $tender->products()->attach([$checkProduct->id], [
                                    'unit' => $product['ED_IZM'],
                                    'quantity' => (integer)$product['QUANTITY'],
                                    'unit_price' => $product['PRICE_ED'],
                                    'total_price' => $product['SUMMA'],
                                    'feature' => null
                                ]);
                            }
                        }
                    }

                }

                foreach ($features as $featureKey => $feature) {
                    foreach ($resultPrices as $priceKey => $price) {
                        if ($featureKey == $priceKey && strlen($price) > 2) {
                            $features[$featureKey]['price'] = $price;
                        }
                    }
                }
            }
            
            foreach ($features as $feature) {
                Feature::create([
                    'feature' => $feature['feature'],
                    'price' => $feature['price'],
                    'tender_id' => $tender->id,
                    'quantity' => 0
                ]);
            }

            $tenderProducts = Tender::query()
                ->where('id', '=', $tender->id)
                ->with('products', function ($query) {
                    $query->orderBy('tender_product.id', 'desc');
                })
                ->first();

            foreach ($tenderProducts->products as $ppp) {
                foreach ($features as $fKey => $fff) {
                    if (TenderProduct::query()
                        ->where('id', '=', $ppp->pivot->id)
                        ->where('total_price', '=', $fff['price'])
                        ->where('feature', '=', null)
                        ->exists()
                    ) {
                        TenderProduct::query()
                            ->where('id', '=', $ppp->pivot->id)
                            ->where('total_price', '=', $fff['price'])
                            ->update([
                                'feature' => $fff['feature']
                            ]);
                        unset($features[$fKey]);
                    }
                }

            }

            $tender->update([
                'status_id' => 3
            ]);
        }


        sleep(rand(1, 5));

        return Command::SUCCESS;
    }

}
