<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ClientCollection;
use App\Http\Resources\UpdateClientCollection;
use App\Models\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ClientApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        if (!json_validate($request->getContent())) {
            return response()->json([
                'STATUS' => false,
                'TENDERS' => 'Json is not valid'
            ]);
        }

        $content = json_decode($request->getContent(), true);

        if ($content['token'] == config("app.token")) {

            $clients = Client::where('xml_id', '=', '0')
                ->get();

            if ($clients->isEmpty()) {
                return response()->json([
                    'STATUS' => false,
                    'MESSAGE' => 'No clients without CLIENT_XML_ID'
                ]);
            } else {
                return response()->json([
                    'STATUS' => true,
                    'CLIENTS' => new ClientCollection($clients)
                ]);
            }

        } else {
            return response()->json([
                'STATUS' => false,
                'MESSAGE' => 'The token is not correct.'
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
            $clients = [];

            foreach ($content['CLIENTS'] as $client) {

                if ($client['CLIENT_XML_ID'] != 0 &&
                Client::where('INN', '=', $client['INN'])
                    ->first()
                ) {
                    $clients[] = tap(Client::where('INN', '=', $client['INN']))
                        ->update([
                            'xml_id' => $client['CLIENT_XML_ID'],
                            'dealer_flag' => $client['DEALER']
                        ])
                        ->first();
                }
            }

            if (!empty($clients)) {
                return response()->json([
                    'STATUS' => true,
                    'MESSAGE' => 'Successfully updated.'
                ]);
            } else {
                return response()->json([
                    'STATUS' => false,
                    'MESSAGE' => "Clients haven't been updated"
                ]);
            }
        } else {
            return response()->json([
                'STATUS' => false,
                'MESSAGE' => 'The token is not correct.'
            ]);
        }
    }

    public function store(Request $request)
    {
        if (!json_validate($request->getContent())) {
            return response()->json([
                'STATUS' => false,
                'TENDERS' => 'Json is not valid'
            ]);
        }

        $content = json_decode($request->getContent(), true);

        if ($content['token'] == config("app.token")) {
            $clients = [];

            foreach ($content['CLIENTS'] as $client) {
                if (!Client::where('INN', '=', $client['INN'])->first()
                    && $client['CLIENT_XML_ID'] != 0) {
                    $clients[] = tap(Client::create([
                        'xml_id' => $client['CLIENT_XML_ID'],
                        'name' => $client['NAME_FULL'],
                        'short_name' => $client['NAME_SHORT'],
                        'INN' => $client['INN'],
                        'KPP' => $client['KPP'],
                        'OGRN' => $client['OGRN'],
                        'address' => $client['ADDRESS'],
                        'director_name' => $client['DIRECTOR_NAME'],
                        'director_post' => $client['DIRECTOR_POST'],
                        'dealer_flag' => $client['DEALER']
                    ]))->first();
                }
            }

            if (!empty($clients)) {
                return response()->json([
                    'STATUS' => true,
                    'MESSAGE' => 'Successfully added.',
                ]);
            } else {
                return response()->json([
                    'STATUS' => false,
                    'MESSAGE' => "Clients haven't been stored",
                ]);
            }
        } else {
            return response()->json([
                'STATUS' => false,
                'MESSAGE' => 'The token is not correct.'
            ]);
        }
    }
}
