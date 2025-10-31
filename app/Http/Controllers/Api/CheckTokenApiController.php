<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CheckTokenApiController extends Controller
{
    public function check(Request $request): JsonResponse
    {
        if (!json_validate($request->getContent())) {
            return response()->json([
                'STATUS' => false,
                'TENDERS' => 'Json is not valid'
            ]);
        }

        $content = json_decode($request->getContent(), true);

        if ($content['token'] == config("app.token")) {
            return response()->json([
                'STATUS' => true,
                'MESSAGE' => 'Token in correct.',
                'TOKEN' => $content['token']
            ]);
        } else {
            return response()->json([
                'STATUS' => false,
                'MESSAGE' => 'The token is not correct.'
            ]);
        }
    }
}
