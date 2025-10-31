<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class UpdateTenderStatusCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        foreach ($this->collection as $tender) {
            $tenders[] = [
                'TENDER_XML_ID' => $tender->xml_id ?? "",
                'NUMBER' => $tender->number,
                'STATUS' => $tender->portal_status,
                'PARTICIPANTS' => [
                    [
                        'CLIENT_XML_ID' => '',
                        'WINNER' => 1,
                    ],
                    [
                        'CLIENT_XML_ID' => '',
                        'WINNER' => 0,
                    ]
                ]
            ];
        }

        return $tenders;
    }
}
