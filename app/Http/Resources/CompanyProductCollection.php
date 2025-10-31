<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CompanyProductCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param Request $request
     * @return array
     */
    public function toArray($request): array
    {
        foreach ($this->collection as $product) {
            $products[] = [
                'NOMENKLATURA_XML_ID' => $product->xml_id,
                'NAME' => $product->name,
                'PARENT' => $product->parent
            ];
        }

        return $products;
    }
}
