<?php

namespace App\Http\Controllers\Tender;

use App\Http\Controllers\Controller;
use App\Models\Tender;
use Illuminate\Http\Request;

class TenderFetchController extends Controller
{
    public function index()
    {
        return Tender::where('number', 'LIKE', '%'.$_GET['number'].'%')
            ->with('status', 'source', 'state')
            ->with('clients', function ($query) {
                $query->orderBy('main_client', 'DESC');
            })
            ->orderBy('id', 'DESC')
            ->limit(15)
            ->get();
    }

    public function sortByStatus()
    {
        if ($_GET['status'] == 0) {

            return Tender::with('status', 'source', 'state')
                ->with('clients', function ($query) {
                    $query->orderBy('main_client', 'DESC');
                })
                ->where('status_id', '!=', 6)
                ->orderBy('id', 'DESC')
                ->limit(15)
                ->get();
        } elseif ($_GET['status'] == 1) {

            return Tender::with('status', 'source', 'state')
                ->with('clients', function ($query) {
                    $query->orderBy('main_client', 'DESC');
                })
                ->where('status_id', '=', 6)
                ->orderBy('id', 'DESC')
                ->limit(15)
                ->get();
        } elseif ($_GET['status'] == 2) {

            return Tender::with('status', 'source', 'state')
                ->with('clients', function ($query) {
                    $query->orderBy('main_client', 'DESC');
                })
                ->orderBy('id', 'DESC')
                ->limit(15)
                ->get();
        }
    }
}
