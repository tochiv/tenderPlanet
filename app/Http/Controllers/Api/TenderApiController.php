<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GetTenderCollection;
use App\Http\Resources\UpdateTenderCollection;
use App\Http\Resources\UpdateTenderStatusCollection;
use App\Models\Tender;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TenderApiController extends Controller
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

        if ($content['token'] == config('app.token')) {

            $tenders = Tender::with('products', 'source', 'dealer')
                ->whereHas('clients', function ($query) {
                    $query->where('client_tender.main_client', '!=', 0);
                })
                ->where('xml_id', '=', "0")
                ->where('status_id', '=', 1)
                ->where('state_id', '!=', 1)
                ->get();
            
            if ($tenders->isEmpty()) {
                return response()->json([
                    'STATUS' => false,
                    'MESSAGE' => 'No tenders without TENDER_XML_ID'
                ]);

            } else {
                return response()->json([
                    'STATUS' => true,
                    'TENDERS' => new GetTenderCollection($tenders)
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

        if ($content['token'] == config('app.token')) {

            foreach ($content['TENDERS'] as $tender) {

                if ($tender['TENDER_XML_ID'] != 0) {

                    if (Tender::where('number', '=', $tender['NUMBER'])
                        ->first()
                    ) {
                        $tenders[] = tap(Tender::where('number', '=', $tender['NUMBER']))
                            ->update([
                                'xml_id' => $tender['TENDER_XML_ID'],
                                'dealer_flag' => $tender['DEALER_XML_TENDER']
                            ])->first();
                    } else {
                        $nonExistent[] = $tender['NUMBER'];
                    }
                }
            }

            if (isset($tenders)) {
                return response()->json([
                    'STATUS' => true,
                    'MESSAGE' => 'Successfully updated.',
                    'NOTENDERS' => $nonExistent ?? 'No'
                ]);
            } else {
                return response()->json([
                    'STATUS' => false,
                    'MESSAGE' => 'Tenders is not correct.'
                ]);
            }

        } else {
            return response()->json([
                'STATUS' => false,
                'MESSAGE' => 'The token is not correct.'
            ]);
        }
    }

    public function statusUpdate(Request $request)
    {
        if (!json_validate($request->getContent())) {
            return response()->json([
                'STATUS' => false,
                'TENDERS' => 'Json is not valid'
            ]);
        }

        $content = json_decode($request->getContent(), true);

        if ($content['token'] == config('app.token')) {

            foreach ($content['TENDERS'] as $tender) {
                if ($tender['TENDER_XML_ID'] != 0 &&
                    Tender::where('xml_id', '=', $tender['TENDER_XML_ID'])
                        ->first()
                ) {
                    $tenders[] = Tender::where('xml_id', '=', $tender['TENDER_XML_ID'])
                        ->first();
                } else {
                    $nonExistent[] = $tender['TENDER_XML_ID'];
                }
            }

            if (isset($tenders)) {
                return response()->json([
                    'STATUS' => true,
                    'TENDERS' => new UpdateTenderStatusCollection($tenders),
                    'NOTENDERS' => $nonExistent ?? 'No'
                ]);
            } else {
                return response()->json([
                    'STATUS' => false,
                    'MESSAGE' => 'Tenders is not correct.',
                    'NOTENDERS' => $nonExistent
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
