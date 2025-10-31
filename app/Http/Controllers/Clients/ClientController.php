<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use App\Http\Filters\DateFilter;
use App\Http\Filters\NumberFilter;
use App\Http\Filters\StringFilter;
use App\Models\AnalyticsFields;
use App\Models\Client;
use App\Models\Tender;
use Illuminate\Support\Facades\DB;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ClientController extends Controller
{
    public function index()
    {
        return view('clients.main', [
            'clients' => DB::table('clients')->paginate()
        ]);
    }

    public function show(int $id)
    {
        $client = Client::where('id', '=', $id)
            ->with('tenders', 'tenders.status')
            ->first();

        $tenders = $client->tenders->unique()->paginate();

        return view('clients.show', [
            'client' => $client,
            'tenders' => $tenders
        ]);
    }
}
