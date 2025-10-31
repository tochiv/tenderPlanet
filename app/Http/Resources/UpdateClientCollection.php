<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class UpdateClientCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        foreach ($this->collection as $client) {
            $clients[] = [
                'CLIENT_XML_ID' => $client->xml_id,
                'INN' => $client->INN,
                'DEALER' => $client->dealer_flag
            ];
        }

        return $clients;
    }
}
