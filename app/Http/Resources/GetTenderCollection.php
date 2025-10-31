<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class GetTenderCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  Request  $request
     * @return array
     */
    public function toArray($request): array
    {
        foreach ($this->collection as $tender) {
            $tenders[] = [
                'NUMBER' => $tender->number,
                'TENDER_XML_ID' => $tender->xml_id ?? "",
                'CLIENT_XML_ID' => $tender->clients[0]->xml_id,
                'PRICE_PLAN' => $tender->price_plan,
                'CURRENCY_ID' => 643,
                'DATE_START' => formatDate($tender->date_start),
                'DATE_END' => formatDate($tender->date_end),
                'DATE_FINAL' => formatDate($tender->date_final),
                'STATUS' => "В Работе",
                'SOURCE' => $tender->source->name,
                'REGION' => $tender->region,
                'DEALER_XML_TENDER' => $tender->dealer_flag,
                'NOMENKLATURA_TENDERA' => new ProductCollection($tender->products),
                'PARTICIPANTS' => [
                    [
                        'CLIENT_XML_ID' => '',
                        'WINNER' => 1,
                    ],
                    [
                        'CLIENT_XML_ID' => '',
                        'WINNER' => 0,
                    ]
                ],
                'FINAL_BUYER' => [
                    [
                        'CLIENT_XML_ID' => '',
                    ],
                    [
                        'CLIENT_XML_ID' => '',
                    ]
                ]
            ];
        }

        return $tenders;
    }
}
