<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\UpdateDealerCollection;
use App\Models\Tender;
use Illuminate\Http\Request;

class DealerApiController
{
    public function updateDealer(Request $request)
    {
        if (!json_validate($request->getContent())) {
            return response()->json([
                'status' => false,
                'TENDERS' => 'Json is not valid'
            ]);
        }

        $content = json_decode($request->getContent(), true);

        if ($content['token'] == config('app.token')) {

            foreach ($content['TENDERS'] as $tender) {

                if ($tender['TENDER_XML_ID'] != 0) {

                    $tenders[] = tap(Tender::where('xml_id', '=', $tender['TENDER_XML_ID']))
                        ->update([
                            'dealer_flag' => $tender['DEALER_XML_TENDER']
                        ])->first();
                }
            }

            if (isset($tenders)) {
                return response()->json([
                    'status' => true,
                    'TENDERS' => new UpdateDealerCollection($tenders)
                ]);
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Tenders is not correct.'
                ]);
            }

        } else {
            return response()->json([
                'status' => false,
                'message' => 'The token is not correct.'
            ]);
        }
    }
}
