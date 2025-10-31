<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class TenderCollection extends ResourceCollection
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
                'CLIENT_XML_ID' => $tender->clients[0]->xml_id,
                'PRICE_PLAN' => $tender->price_plan,
                'DATE_START' => $tender->date_start,
                'DATE_END' => $tender->date_end,
                'DATE_FINAL' => $tender->date_final,
                'STATUS' => 0,
                'SOURCE' => $tender->source->name,
                'REGION' => $tender->region,
                'DEALER_XML_TENDER' => $tender->dealer->xml_id ?? '',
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
