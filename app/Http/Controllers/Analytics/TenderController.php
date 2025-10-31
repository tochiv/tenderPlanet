<?php

namespace App\Http\Controllers\Analytics;

use App\Http\Controllers\Controller;
use App\Http\Filters\DateFilter;
use App\Http\Filters\NumberFilter;
use App\Http\Filters\StringFilter;
use App\Models\AnalyticsFields;
use App\Models\Currency;
use App\Models\ExchangeRate;
use App\Models\Tender;
use Illuminate\Support\Facades\DB;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\Request;

class TenderController extends AnalyticsController
//difference between this and auctions controller is usage of custom functions and downloaded lib QueryBuilder
{
    public function __construct(Request $request)
    {
        parent::__construct($request, 'tenders');
    }

    public function index(Request $request)
    {
        ini_set('memory_limit', '2048M');

        $builder = QueryBuilder::for(Tender::class)
            ->leftJoin('statuses', 'tenders.status_id', '=', 'statuses.id')
            ->leftJoin('clients as winners', 'tenders.winner_id', '=', 'winners.id')
            ->leftJoin('clients as counteragents', 'tenders.main_client_id', '=', 'counteragents.id')
            ->leftJoin('sources', 'tenders.source_id', '=', 'sources.id')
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
//dd($builder->toSql());
        $tenders = $builder->offset(($this->page - 1) * $this->perPage)->limit($this->perPage)->get($this->fieldList);

        $viewData = $this->formViewData($tenders, $this->fields);

        return view('analytics.list', [
            'page_id' => $this->page_id,
            'rows' => $viewData,
            'fields' => $this->fields,
            'allFields' => $this->allFields,
            'title' => 'Сводный интерфейс по аукционам',
            'lastPage' => round($count / $this->perPage),
        ]);
    }
}
