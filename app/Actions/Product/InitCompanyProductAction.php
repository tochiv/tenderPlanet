<?php

namespace App\Actions\Product;

use App\Actions\Tender\ProductParseAction;
use App\Models\TenderProduct;

class InitCompanyProductAction
{
    public function init()
    {
        foreach (TenderProduct::all() as $product) {

            //Проволока

            if ($product->group_id == 13) {
                $product->update([
                    'company_product_id' => 19
                ]);

                continue;
            }

            //PTFE

            if ($product->group_id == 12) {
                $product->update([
                    'company_product_id' => 5
                ]);

                continue;
            }

            //Неолен

            if ($product->group_id == 11) {
                $product->update([
                    'company_product_id' => 31
                ]);

                continue;
            }

            //Фтолен

            if ($product->group_id == 10) {
                $product->update([
                    'company_product_id' => 34
                ]);

                continue;
            }

            //Супрамид

            if ($product->group_id == 9) {
                $product->update([
                    'company_product_id' => 29
                ]);

                continue;
            }

            //Полиамид

            if ($product->group_id == 8) {
                if (str_contains($product->feature, 'плетён') ||
                    str_contains($product->feature, 'плетен') ||
                    str_contains($product->feature, 'многофиламентная') ||
                    str_contains($product->feature, 'полинить')
                ) {
                    $product->update([
                        'company_product_id' => 16
                    ]);
                } else {
                    $product->update([
                        'company_product_id' => 11
                    ]);
                }

                continue;
            }

            //Полиэстер

            if ($product->group_id == 7) {
                $product->update([
                    'company_product_id' => 17
                ]);

                continue;
            }

            // Даклон

            if ($product->group_id == 6) {
                if (str_contains($product->feature, 'плетён') ||
                    str_contains($product->feature, 'плетен') ||
                    str_contains($product->feature, 'многофиламентн') ||
                    str_contains($product->feature, 'полинить') ||
                    str_contains($product->feature, 'неокрашенн')
                ) {
                    $product->update([
                        'company_product_id' => 15
                    ]);
                }

                if (str_contains($product->feature, 'с полиэтиленом') ||
                    str_contains($product->feature, 'полиэтилен') ||
                    str_contains($product->feature, 'Полиэтилен') ||
                    str_contains($product->feature, 'полиэтилентерифталат')
                ) {
                    $product->update([
                        'company_product_id' => 4
                    ]);
                }

                if (str_contains($product->feature, 'мононить') &&
                    !(str_contains($product->feature, 'полиэтилен')) ||
                    str_contains($product->feature, 'с полиэтиленом')
                ) {
                    $product->update([
                        'company_product_id' => 13
                    ]);
                }else {
                    $product->update([
                        'company_product_id' => 13
                    ]);
                }

                continue;
            }

            //Шёлк

            if ($product->group_id == 5) {
                if (str_contains($product->feature, 'плетён') ||
                    str_contains($product->feature, 'плетен') ||
                    str_contains($product->feature, 'многофиламентн') ||
                    str_contains($product->feature, 'полинить')
                ) {
                    $product->update([
                        'company_product_id' => 20
                    ]);
                } else {
                    $product->update([
                        'company_product_id' => 2
                    ]);
                }

                continue;
            }

            //Кетгут

            if ($product->group_id == 4) {
                if (str_contains($product->feature, 'хром')
                ) {
                    $product->update([
                        'company_product_id' => 24
                    ]);
                } else {
                    $product->update([
                        'company_product_id' => 23
                    ]);
                }

                continue;
            }

            //Сугрикол

            if ($product->group_id == 3) {
                if (str_contains($product->feature, 'с насечками') ||
                    str_contains($product->feature, 'самофиксирующаяся')
                ) {
                    $product->update([
                        'company_product_id' => 32
                    ]);
                } elseif (str_contains($product->feature, 'антисептик') ||
                    str_contains($product->feature, 'антибакт') ||
                    str_contains($product->feature, 'антимикр')
                ) {
                    $product->update([
                        'company_product_id' => 1
                    ]);
                } elseif (str_contains($product->feature, 'полиглекапрон') ||
                    str_contains($product->feature, 'поли (гликолида-со-ε-капролактона)') ||
                    str_contains($product->feature, 'кополимер или сополимер 75% гликолида и 25% Є -капролактона') ||
                    str_contains($product->feature, 'гликолида и эпсилон-капролактона')
                ) {
                    $product->update([
                        'company_product_id' => 27
                    ]);
                } else {
                    $product->update([
                        'company_product_id' => 25
                    ]);
                }

                continue;
            }

            //Викрол

            if ($product->group_id == 2) {
                if (str_contains($product->feature, 'антисептик') ||
                    str_contains($product->feature, 'антибакт') ||
                    str_contains($product->feature, 'антимикр')
                ) {
                    $product->update([
                        'company_product_id' => 12
                    ]);
                } elseif (str_contains($product->feature, '35-45') ||
                    str_contains($product->feature, 'до 45') ||
                    str_contains($product->feature, 'до 42') ||
                    str_contains($product->feature, 'не более 42 дней') ||
                    str_contains($product->feature, 'около 42дней') ||
                    str_contains($product->feature, 'бысторассасывающийся') ||
                    str_contains($product->feature, 'низкомолекулярный')
                ) {
                    $product->update([
                        'company_product_id' => 22
                    ]);
                } elseif (str_contains($product->feature, '56-70') ||
                    str_contains($product->feature, '56 и 70-сут') ||
                    str_contains($product->feature, 'от не менее 56 дней до не более 70 дней') ||
                    str_contains($product->feature, '60-70') ||
                    str_contains($product->feature, '50-70') ||
                    str_contains($product->feature, 'до 70')
                ) {
                    $product->update([
                        'company_product_id' => 9
                    ]);
                } else {
                    $product->update([
                        'company_product_id' => 9
                    ]);
                }

                continue;
            }

            //PGA

            if ($product->group_id == 1) {
                if (str_contains($product->feature, 'антисептик') ||
                    str_contains($product->feature, 'антибакт') ||
                    str_contains($product->feature, 'антимикр')
                ) {
                    $product->update([
                        'company_product_id' => 3
                    ]);
                } elseif (str_contains($product->feature, '35-45') ||
                    str_contains($product->feature, 'до 45') ||
                    str_contains($product->feature, 'до 42') ||
                    str_contains($product->feature, 'не более 42 дней') ||
                    str_contains($product->feature, 'бысторассасывающийся') ||
                    str_contains($product->feature, 'низкомолекулярный')
                ) {
                    $product->update([
                        'company_product_id' => 21
                    ]);
                } elseif (str_contains($product->feature, '60-80') ||
                    str_contains($product->feature, '60-90') ||
                    str_contains($product->feature, 'не менее 65 и не более 70')
                ) {
                    $product->update([
                        'company_product_id' => 10
                    ]);
                } else {
                    $product->update([
                        'company_product_id' => 10
                    ]);
                }
            }
        }
    }
}
