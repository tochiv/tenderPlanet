<?php

namespace App\Http\Controllers\Analytics;

use App\Http\Controllers\Controller;
use App\Http\Filters\DateFilter;
use App\Http\Filters\NumberFilter;
use App\Http\Filters\StringFilter;
use App\Models\AnalyticsFields;
use App\Models\Client;
use App\Models\Tender;
use App\Models\TenderProduct;
use Illuminate\Support\Facades\DB;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\Request;

class ClientsController extends AnalyticsController
{
    public function __construct(Request $request)
    {
        parent::__construct($request, 'clients');
    }

    public function index(Request $request)
    {
        ini_set('memory_limit', '2048M');

        $builder = QueryBuilder::for(Client::where('closed', '=', 1))
            //basic products joins
            ->leftJoin('client_tender', 'client_tender.client_id', '=', 'clients.id')
            ->leftJoin('tenders', 'client_tender.tender_id', '=', 'tenders.id')
            ->allowedFilters($this->filters)
            ->allowedSorts($this->sorts);

        if ($this->search && $this->search !== '') {
            $builder->where(function ($subQuery) {
                foreach ($this->fields as $field) {
                    $subQuery->orWhere($field->property, 'LIKE', "%" . $this->search . "%");
                }
            });
        }

        $count = $builder->count();

        $clients = $builder->offset(($this->page - 1) * $this->perPage)->limit($this->perPage)->get($this->fieldList);

        return view('analytics.list', [
            'page_id' => 'clients',
            'rows' => $this->formViewData($clients->paginate(7, 1), $this->fields),
            'fields' => $this->fields,
            'allFields' => $this->allFields,
            'title' => 'Сводный интерфейс по покупателям в закрытых аукционах',
            'lastPage' => round($count / $this->perPage),
        ]);
    }

    public function show(Request $request, int $id)
    {
        $client = Client::where('id', '=', $id)
            ->with('tenders', 'tenders.status')
            ->first();

//        $builder = QueryBuilder::for(Tender::where('tenders.main_client_id', '=', $id))
//            ->leftJoin('statuses', 'tenders.status_id', '=', 'statuses.id')
//            ->leftJoin('clients as winners', 'tenders.winner_id', '=', 'winners.id')
//            ->leftJoin('clients as counteragents', 'tenders.main_client_id', '=', 'counteragents.id')
//            ->leftJoin('sources', 'tenders.source_id', '=', 'sources.id')
//            ->allowedFilters($this->filters)
//            ->allowedSorts($this->sorts);
//
//        if ($this->search && $this->search !== '') {
//            $builder->where(function ($subQuery) {
//                foreach ($this->fields as $field) {
//                    $subQuery->orWhere($field->property, 'LIKE', "%" . $this->search . "%");
//                }
//            });
//        }
//        $count = $builder->count();
//
//        $rows = $builder->offset(($this->page - 1) * $this->perPage)->limit($this->perPage)->get($this->fieldList);
//
//        $count = $rows->count();
//        if ($this->page > $count) $this->page = $count;

        return view('analytics.client', [
            'client' => $client,
            'page_id' => 'tenders',
            'rows' => [],//$this->formViewData($rows, $fields),
            'fields' => [], //$fields,
            'allFields' => [], //$allFields,
            'lastPage' => 1, //round($count / 10)
        ]);
    }
}
