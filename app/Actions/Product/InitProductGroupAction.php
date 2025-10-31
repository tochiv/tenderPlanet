<?php

namespace App\Actions\Product;

use App\Models\Tender;
use App\Models\TenderProduct;

class InitProductGroupAction
{
    public function init()
    {
        foreach (TenderProduct::all() as $product) {

            if ((str_contains($product->getCode($product->product_id), '21.20.24.120') ||
                str_contains($product->getCode($product->product_id), '32.50.50.190-00002444') ||
                str_contains($product->feature, '90% и лактида 10%') ||
                str_contains($product->feature, 'USP') ||
                str_contains($product->getName($product->product_id), 'нить') ||
                str_contains($product->getName($product->product_id), 'шовный') ||
                str_contains($product->getName($product->product_id), 'Нить') ||
                str_contains($product->getName($product->product_id), 'Шовный') ||
                str_contains($product->feature, 'шовный') ||
                str_contains($product->feature, 'нить')) &&
                !str_contains($product->feature, '21.10.60.191')
            ) {

                //PGA

                if (
                    str_contains($product->feature, 'полигликолид') ||
                    str_contains($product->feature, 'гидроксиуксусная кислота') ||
                    str_contains($product->feature, 'полигликолевой кислоты') ||
                    str_contains($product->feature, 'полимеризацией гликолевой кислоты') ||
                    str_contains($product->feature, 'ПГА') ||
                    str_contains($product->feature, 'PGA') ||
                    str_contains($product->getCode($product->product_id), '00000020') ||
                    str_contains($product->getCode($product->product_id), '00000033') ||
                    str_contains($product->feature, '00000033') ||
                    str_contains($product->feature, '00000020') ||
                    str_contains($product->feature, '(PGA)') ||
                    str_contains($product->feature, 'полигликолиевая/гликолиевая кислота') ||
                    str_contains($product->feature, 'полигликолиевая/гликолиевая кислота')
                ) {
                    $product->update([
                        'group_id' => 1
                    ]);

                    continue;
                }


                //Викрол

                if (
                    ((str_contains($product->feature, 'гликолид') &&
                        str_contains($product->feature, 'лактид')) ||
                    (str_contains($product->feature, 'рассас') && !str_contains($product->feature, 'нерассас')
                        && str_contains($product->feature, 'полиэфир')
                    ) ||
                    str_contains($product->feature, 'полиглактин') ||
                    str_contains($product->getName($product->product_id), 'полиглактин') ||
                    $product->product_id == 10 ||
                    str_contains($product->getCode($product->product_id), '00000006') ||
                    str_contains($product->feature, 'гликолиевая и молочная кислота') ||
                    str_contains($product->feature, 'гликолиевая и молочная кислота') ||
                    str_contains($product->feature, 'на основе гликолиевой кислоты') ||
                    str_contains($product->feature, 'рассасывающийся полиэфир') ||
                    str_contains($product->feature, 'гликолид 90%, лактид 10%') ||
                    str_contains($product->feature, 'ПГЛА') ||
                    str_contains($product->feature, 'PGLA') ||
                    str_contains($product->feature, '00000008') ||
                    str_contains($product->feature, '90%') ||
                    str_contains($product->feature, 'сополимер гликолида и L-лактид') ||
                    str_contains($product->feature, 'гликолид-ко-L-лактид 90/10'))
                    && !str_contains($product->feature, 'Полиэтилентерефталат')
                ) {
                    $product->update([
                        'group_id' => 2
                    ]);

                    continue;
                }

                //Сугрикол

                if (str_contains($product->feature, 'полидиоксанон') ||
                    str_contains($product->feature, 'полиглекапрон') ||
                    str_contains($product->getName($product->product_id), 'полиглекапрон') ||
                    str_contains($product->feature, 'полиэфир поли-п-диоксанона') ||
                    str_contains($product->feature, 'ПДС') ||
                    str_contains($product->feature, 'PDS') ||
                    str_contains($product->feature, 'полиэфир поли-п-диоксанона') ||
                    str_contains($product->feature, 'полиэстер поли р-диоксанона') ||
                    str_contains($product->feature, 'поли (гликолида-со-ε-капролактона)') ||
                    str_contains($product->feature, 'гликолида и эпсилон-капролактона') ||
                    str_contains($product->feature, 'кополимер или сополимер 75% гликолида и 25% Є -капролактона')
                ) {
                    $product->update([
                        'group_id' => 3
                    ]);

                    continue;
                }

                //Кетгут

                if (str_contains($product->feature, 'коллаген') ||
                    str_contains($product->feature, 'кетгут') ||
                    str_contains($product->getName($product->product_id), 'кетгут') ||
                    str_contains($product->feature, 'кетгутовая')
                ) {
                    $product->update([
                        'group_id' => 4
                    ]);

                    continue;
                }

                //Шёлк

                if (str_contains($product->feature, 'фиброи') ||
                    str_contains($product->feature, 'Bombyx Mori') ||
                    str_contains($product->getName($product->product_id), 'шелк') ||
                    str_contains($product->getCode($product->product_id), '00000014')
                ) {
                    $product->update([
                        'group_id' => 5
                    ]);

                    continue;
                }

                //Даклон..

                if (str_contains($product->feature, 'полипропилен') ||
                    str_contains($product->feature, 'Полипропилен') ||
                    str_contains($product->feature, 'лавсан') ||
                    str_contains($product->feature, 'полиолефин') ||
                    str_contains($product->getName($product->product_id), 'полиолефин') ||
                    str_contains($product->feature, 'капрон крученый') ||
                    str_contains($product->feature, 'модифицированный полиамид') ||
                    str_contains($product->feature, 'крученый полиамид') ||
                    str_contains($product->feature, 'полиамид кручен') ||
                    str_contains($product->feature, 'неокрашенн') ||
                    str_contains($product->feature, 'полиэтилентерифталат') ||
                    str_contains($product->feature, 'полиэтилентерефтелат')
                ) {
                    $product->update([
                        'group_id' => 6
                    ]);

                    continue;
                }

                //Полиэстер..

                if (str_contains($product->feature, 'ПЭТФ') ||
                    str_contains($product->feature, 'Полиэтилен') ||
                    str_contains($product->getCode($product->product_id), '21.20.24.120-00000032') ||
                    ((str_contains($product->feature, 'полиэтилентерефталат') ||
                            str_contains($product->feature, 'Полиэтилентерефталат')) ||
                        str_contains($product->feature, 'полиэтилентерефтелат')
                        && (str_contains($product->feature, 'покрыт') || str_contains($product->feature, 'Покрыт'))

                    )
                ) {
                    $product->update([
                        'group_id' => 7
                    ]);

                    continue;
                }

                //Полиамид..

                if ((str_contains($product->feature, 'полиамид') &&
                        str_contains($product->feature, 'нейлон')) ||
                    str_contains($product->feature, 'полиамидная мононить') ||
                    str_contains($product->feature, 'полиамидная') ||
                    str_contains($product->feature, 'полиамидная плетеная') ||
                    str_contains($product->feature, '00000018') ||
                    str_contains($product->getCode($product->product_id), '00000018') ||
                    str_contains($product->feature, 'капрон монофиламентный') ||
                    str_contains($product->feature, 'Капрон (плетеная )') ||
                    str_contains($product->feature, 'Нить Капрон-С (плетеная )') ||
                    (str_contains($product->feature, 'плетён') &&
                        str_contains($product->feature, 'полиамид')) ||
                    (str_contains($product->feature, 'капрон') &&
                        str_contains($product->feature, 'плетен')) ||
                    (str_contains($product->feature, 'нейлон') &&
                        str_contains($product->feature, 'плетен'))
                ) {
                    $product->update([
                        'group_id' => 8
                    ]);

                    continue;
                }

                //Супрамид

                if (str_contains($product->feature, 'полимерная оболочка') ||
                    str_contains($product->feature, 'псевдомононить')
                ) {
                    $product->update([
                        'group_id' => 9
                    ]);

                    continue;
                }

                //Фтолен

                if (str_contains($product->feature, 'поливинилиденфторид') ||
                    str_contains($product->feature, 'частично фторированный полимер') ||
                    str_contains($product->feature, 'ПВДФ') ||
                    str_contains($product->feature, 'PVDF')
                ) {
                    $product->update([
                        'group_id' => 10
                    ]);

                    continue;
                }

                //Неолен

                if (str_contains($product->feature, 'полиуретан')) {
                    $product->update([
                        'group_id' => 11
                    ]);

                    continue;
                }

                //PTFE

                if (str_contains($product->feature, 'политетрафторэтилен') ||
                    str_contains($product->feature, 'тефлон') ||
                    str_contains($product->feature, 'ПТФЭ') ||
                    str_contains($product->feature, 'PTFE')
                ) {
                    $product->update([
                        'group_id' => 12
                    ]);

                    continue;
                }

                //Сталь

                if (str_contains($product->feature, 'сталь')
                    || str_contains($product->feature, 'нержавеющей стали')) {
                    $product->update([
                        'group_id' => 13
                    ]);
                }
            } else {
                $product->update([
                    'group_id' => NULL,
                    'company_product_id' => NULL
                ]);
            }
        }
    }
}
