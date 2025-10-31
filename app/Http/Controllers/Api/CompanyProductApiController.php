<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CompanyProductCollection;
use App\Models\CompanyProduct;
use Illuminate\Http\Request;

class CompanyProductApiController extends Controller
{
    public function index(Request $request)
    {
        if (!json_validate($request->getContent())) {
            return response()->json([
                'STATUS' => false,
                'TENDERS' => 'Json is not valid'
            ]);
        }

        $content = json_decode($request->getContent(), true);

        if ($content['token'] == config("app.token") && isset($content['parent'])) {
            $products = CompanyProduct::where('parent', '=', $content['parent'])->get();

            return response()->json([
                'STATUS' => true,
                'CATEGORIES' => new CompanyProductCollection($products)
            ]);
        } else {
            return response()->json([
                'STATUS' => false,
                'MESSAGE' => 'Request is not correct.'
            ]);
        }
    }

    public function update(Request $request)
    {
        if (!json_validate($request->getContent())) {
            return response()->json([
                'STATUS' => false,
                'TENDERS' => 'Json is not valid'
            ]);
        }

        $content = json_decode($request->getContent(), true);

        if ($content['token'] == config("app.token")) {

            foreach ($content['CATEGORIES'] as $client) {

                CompanyProduct::insertOrIgnore([
                    'name' => $client['NAME'],
                    'parent' => $client['PARENT'],
                    'xml_id' => $client['NOMENKLATURA_XML_ID']
                ]);

            }

            return response()->json([
                'STATUS' => true,
                'MESSAGE' => 'Successfully added.'
            ]);

        } else {
            return response()->json([
                'STATUS' => false,
                'MESSAGE' => 'Request is not correct.'
            ]);
        }
    }
}
