<?php

namespace App\Http\Controllers\Analytics;

use App\Http\Controllers\Controller;
use App\Http\Filters\DateFilter;
use App\Http\Filters\NumberFilter;
use App\Http\Filters\StringFilter;
use App\Models\AnalyticsFields;
use App\Models\ClosedTenderProducts;
use App\Models\Product;
use App\Models\Tender;
use App\Models\TenderProduct;
use Illuminate\Support\Facades\DB;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\Request;

class ProductsController extends AnalyticsController
//difference between this and auctions controller is usage of custom functions and downloaded lib QueryBuilder
{
    private $openedFields = [];
    private $closedFields = [];
    private $sort = '';
    private $openedFieldList = [];
    private $closedFieldList = [];
    private $openedEmptyFieldList = [];
    private $closedEmptyFieldList = [];

    public function __construct(Request $request)
    {
        $this->sort = $request->get('sort');

        parent::__construct($request, 'products');

        $this->fields = AnalyticsFields::where('page_id', 'products')->get();

        $openedIDList = [];
        $closedIDList = [];

        foreach (AnalyticsFields::where('page_id', 'products')->get() as $field) {
            $filter = '';

            if ($field->type === 'string') {
                $filter = AllowedFilter::custom($field->alias, new StringFilter, $field->property);
            } else if ($field->type === 'number') {
                $filter = AllowedFilter::custom($field->alias, new NumberFilter, $field->property);
            } else if ($field->type === 'date') {
                $filter = AllowedFilter::custom($field->alias, new DateFilter, $field->property);
            }

            if ($field->type === 'id' || AnalyticsFields::where('alias', '=', $field->alias)
                    ->where('page_id', '=', 'products')
                    ->count() === 2) {
                if ($field->for_closed == 1 && $field->for_opened == 1) {
                    $openedIDList[] = $field->property . ' as ' . $field->alias;
                    $closedIDList[] = $field->property . ' as ' . $field->alias;
                } else if ($field->for_closed == 1) {
                    $closedIDList[] = $field->property . ' as ' . $field->alias;
                } else {
                    $openedIDList[] = $field->property . ' as ' . $field->alias;
                }
            } else {
                if ($field->for_opened == 1) {
                    $this->openedFields[] = $field;
                    $this->openedSorts[] = $field->alias;
                    $this->openedFilters[] = $filter;
                    $this->openedFieldList[] = $field->property . ' as ' . $field->alias;

                    if ($field->for_closed == 0) {
                        $this->closedFieldList[] = DB::raw('null as `' . $field->alias . '`');
                    }
                }

                if ($field->for_closed == 1) {
                    $this->closedFields[] = $field;
                    $this->closedSorts[] = $field->alias;
                    $this->closedFilters[] = $filter;
                    $this->closedFieldList[] = $field->property . ' as ' . $field->alias;

                    if ($field->for_opened == 0) {
                        $this->openedFieldList[] = DB::raw('null as `' . $field->alias . '`');
                    }
                }
            }
        }

        $this->openedFieldList = array_merge($openedIDList, $this->openedFieldList);
        $this->closedFieldList = array_merge($closedIDList, $this->closedFieldList);

//        $this->openedFieldList = array_merge($this->openedFieldList, $this->openedEmptyFieldList);
//        $this->closedFieldList = array_merge($this->closedEmptyFieldList, $this->closedFieldList);
//        dd([$this->openedFieldList, $this->closedFieldList]);
    }

    public function index(Request $request)
    {
        ini_set('memory_limit', '2048M');

        $openedBuilder = QueryBuilder::for(TenderProduct::class)
            ->leftJoin('tenders', 'tender_product.tender_id', '=', 'tenders.id')
            ->leftJoin('products', 'tender_product.product_id', '=', 'products.id')
            ->leftJoin('company_product_groups', 'company_product_groups.id', '=', 'tender_product.group_id')
            ->leftJoin('company_products', 'company_products.id', '=', 'tender_product.company_product_id')
            ->leftJoin('clients as counteragents', 'tenders.main_client_id', '=', 'counteragents.id')
            ->leftJoin('sources', 'tenders.source_id', '=', 'sources.id')
            ->leftJoin('statuses', 'tenders.status_id', '=', 'statuses.id')
            ->leftJoin('states', 'tenders.state_id', '=', 'states.id');

        $closedBuilder = QueryBuilder::for(ClosedTenderProducts::class)
            ->leftJoin('tenders', 'closed_tender_products.tender_id', '=', 'tenders.id')
            ->leftJoin('clients as winners', 'tenders.winner_id', '=', 'winners.id')
            ->leftJoin('clients as counteragents', 'tenders.main_client_id', '=', 'counteragents.id')
            ->leftJoin('sources', 'tenders.source_id', '=', 'sources.id')
            ->leftJoin('statuses', 'tenders.status_id', '=', 'statuses.id')
            ->leftJoin('states', 'tenders.state_id', '=', 'states.id');

//        $openedBuilder
        //basic tenders joins
//            ->allowedFilters($this->openedFilters)
//            ->allowedSorts($this->openedSorts);
//        $closedBuilder
        //basic tenders joins
//            ->allowedFilters($this->closedFilters)
//            ->allowedSorts($this->closedSorts);

        if ($this->search !== null) {
            $openedBuilder->where(function ($subQuery) {
                foreach ($this->openedFields as $field) {
                    $subQuery->orWhere($field->property, 'LIKE', "%" . $this->search . "%");
                }
            });

            $closedBuilder->where(function ($subQuery) {
                foreach ($this->closedFields as $field) {
                    $subQuery->orWhere($field->property, 'LIKE', "%" . $this->search . "%");
                }
            });
        }

        $openedCount = $openedBuilder->count();
        $closedCount = $closedBuilder->count();
        $count = $openedCount + $closedCount;

        $openedProducts = $openedBuilder
            ->select($this->openedFieldList)
            ->allowedFilters($this->filters)
            ->allowedSorts($this->sorts);

        $closedProducts = $closedBuilder
            ->select($this->closedFieldList)
            ->allowedFilters($this->filters)
            ->allowedSorts($this->sorts);

        $products = $openedProducts
            ->unionAll($closedProducts);

        if ($this->sort !== '' && $this->sort !== null) {
            $this->customSort($request, $products);
        }

        $products->limit($this->perPage)
            ->offset(($this->page - 1) * $this->perPage);
//dd($products->get());
//        dd($products->toSql());
//        $products = $openedProducts->union($closedProducts)->select($this->fieldList)->get();
//        dd($products);

        return view('analytics.list', [
            'page_id' => $this->page_id,
            'rows' => $this->formViewData($products->get(), $this->fields),
            'fields' => $this->fields,
            'allFields' => $this->allFields,
            'title' => 'Сводный интерфейс по номенклатуре аукционов',
            'lastPage' => round($count / $this->perPage),
        ]);
    }

    public function customSort($request, &$query)
    {
        $sorts = explode(',', $this->sort);
        if (count($sorts)) {
            foreach ($sorts as $sort) {
                $order = 'asc';
                if (str_starts_with($sort, '-')) {
                    $order = 'desc';
                }
                $columnName = ltrim($sort, '-');
                $query->orderBy($columnName, $order);
            }
        }
    }
}
