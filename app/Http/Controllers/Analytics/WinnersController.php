<?php

namespace App\Http\Controllers\Analytics;

use App\Http\Controllers\Controller;
use App\Http\Filters\DateFilter;
use App\Http\Filters\NumberFilter;
use App\Http\Filters\StringFilter;
use App\Models\AnalyticsFields;
use App\Models\Client;
use App\Models\Tender;
use Illuminate\Database\Eloquent\Collection;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\Request;

class WinnersController extends AnalyticsController
{
    public function __construct(Request $request)
    {
        parent::__construct($request, 'winners');
    }

    public function index(Request $request)
    {
        ini_set('memory_limit', '2048M');

        $winnersList = [];
        foreach (Tender::where('closed', '=', 1)
                     ->where('winner_id', '!=', null)
                     ->get('winner_id')
                     ->toArray() as $tender) {
            $winnersList[] = $tender['winner_id'];
        }

        $builder = QueryBuilder::for(Client::whereIn('clients.id', $winnersList))
            //basic products joins
            ->leftJoin('tenders', 'tenders.winner_id', '=', 'clients.id')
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
            'page_id' => 'winners',
            'rows' => $this->formViewData($clients->paginate(7, 1), $this->fields),
            'fields' => $this->fields,
            'allFields' => $this->allFields,
            'title' => 'Сводный интерфейс по победителям в закрытых аукционах',
            'lastPage' => round($count / $this->perPage),
        ]);
    }

    public function show(Request $request, int $id)
    {
        $client = Client::where('id', '=', $id)
            ->with('tenders', 'tenders.status')
            ->first();

        return view('analytics.winner', [
            'winner' => $client,
            'page_id' => 'tenders',
            'rows' => [],//$this->formViewData($rows, $fields),
            'fields' => Collection::empty(), //$fields,
            'allFields' => Collection::empty(), //$allFields,
            'lastPage' => 1, //round($count / 10)
        ]);

        $fieldsBuilder = AnalyticsFields::where('page_id', 'tenders');
        $fields = $fieldsBuilder->get();

        $columns = explode(',', $request->get('columns'));
        $search = $request->get('search');

        $allFieldsBuilder = AnalyticsFields::where('page_id', 'tenders');
        $allFields = $allFieldsBuilder->get();

        if ($columns != null && $columns != '' && $columns[0] != null && $columns[0] != '') {
            $fieldsBuilder = $allFieldsBuilder->whereIn('id', $columns);
            $fields = $fieldsBuilder->get();
        } else {
            $fieldsBuilder = $allFieldsBuilder;
            $fields = $allFields;
        }

        $dynamicalFilters = [];
        $fieldsListToGet = [];
        foreach ($fields as $field) {
            if ($field->property && $field->alias) {
                if ($field->type === 'string') {
                    $dynamicalFilters[] = AllowedFilter::custom($field->alias, new StringFilter, $field->property);
                } else if ($field->type === 'number') {
                    $dynamicalFilters[] = AllowedFilter::custom($field->alias, new NumberFilter, $field->property);
                } else if ($field->type === 'date') {
                    $dynamicalFilters[] = AllowedFilter::custom($field->alias, new DateFilter, $field->property);
                }

                $fieldsListToGet[] = $field->property . ' as ' . $field->alias;
            }
        }

        $builder = QueryBuilder::for(Tender::where('tenders.main_client_id', '=', $id))
            ->leftJoin('statuses', 'tenders.status_id', '=', 'statuses.id')
            ->leftJoin('clients as winners', 'tenders.winner_id', '=', 'winners.id')
            ->leftJoin('clients as counteragents', 'tenders.main_client_id', '=', 'counteragents.id')
            ->leftJoin('sources', 'tenders.source_id', '=', 'sources.id')
            ->allowedFilters($dynamicalFilters);

        $rows = $builder->get($fieldsListToGet);

        $count = $rows->count();
        if ($this->page > $count) $this->page = $count;

        return view('analytics.winner', [
            'winner' => $client,
            'rows' => $this->formViewData($rows, $fields),
            'fields' => $fields,
            'allFields' => $allFields,
            'lastPage' => round($count / 10)
        ]);
    }
}
