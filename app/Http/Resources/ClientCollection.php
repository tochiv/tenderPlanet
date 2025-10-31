<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ClientCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param  Request  $request
     * @return array
     */
    public function toArray($request): array
    {
        foreach ($this->collection as $client) {
            $clients[] = [
                'CLIENT_XML_ID' => $client->xml_id,
                'NAME_FULL' => $client->name,
                'NAME_SHORT' => $client->short_name,
                'INN' => $client->INN,
                'KPP' => $client->KPP,
                'OGRN' => $client->OGRN,
                'ADDRESS' => $client->address,
                'DIRECTOR_NAME' => $client->director_name,
                'DIRECTOR_POST' => $client->director_post,
                'DEALER' => $client->dealer_flag
            ];
        }

        return $clients;
    }
}
