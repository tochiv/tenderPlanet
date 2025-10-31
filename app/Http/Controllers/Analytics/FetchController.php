<?php

namespace App\Http\Controllers\Analytics;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tender;
use DB;

class FetchController extends Controller
{
    public function main()
    {
        $tenders = Tender::where('created_at', '>=', now()->subDays(7))->get();

          dd($tenders);
    }
}
