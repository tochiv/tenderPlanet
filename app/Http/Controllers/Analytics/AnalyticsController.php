<?php

namespace App\Http\Controllers\Analytics;

use App\Http\Controllers\Controller;
use App\Http\Filters\DateFilter;
use App\Http\Filters\NumberFilter;
use App\Http\Filters\CurrencyNumberFilter;
use App\Http\Filters\StringFilter;
use App\Models\AnalyticsFields;
use App\Models\Currency;
use App\Models\ExchangeRate;
use Spatie\QueryBuilder\AllowedFilter;
use Symfony\Component\HttpFoundation\Request;

class AnalyticsController extends Controller
{
    protected $page_id = '';
    protected int $page = 1;
    protected int $perPage = 30;
    protected $search;
    protected array $filters = [];
    protected $sorts = [];
    protected $fields = [];
    protected $allFields = [];
    protected array $fieldList = [];
    protected $currencyFields = [];

    // for telling the diff between prod controllers and others
    //actually it is needed to initiate process of getting tenders type from URI
    protected $type;

    protected function __construct(Request $request, $page_id)
    {
        $this->page_id = $page_id;

        $this->currencyFields = AnalyticsFields::where('page_id', $this->page_id)
            ->where('type', 'currency_number')
            ->pluck('id')
            ->toArray();

        $type = $request->get('type');
        if ($type === 'opened' || $type === 'closed') {
            $this->type = $type;
        } else {
            $this->type = 'opened';
        }

        $page = $request->get('page');
        $this->page = (isset($page) && (int)$page != 0) ? $page : 1;

        $perPage = $request->get('per_page');
        $this->perPage = (isset($perPage) && (int)$perPage != 0) ? $perPage : 30;

        $columns = explode(',', $request->get('columns'));

        $search = $request->get('search');
        $this->search = (isset($search) && $search && $search != '') ? $search : null;

        $allFieldsBuilder = $this->allFieldsBuilder();

        if ($columns != null && $columns != '' && $columns[0] != null && $columns[0] != '') {
            $fieldsBuilder = $allFieldsBuilder->whereIn('id', $columns)
                ->orWhere(function (\Illuminate\Database\Eloquent\Builder $query) {
                    $query->where('page_id', '=', $this->page_id)
                        ->where('type', '=', 'id');
                });

            $this->fields = $fieldsBuilder->get();
        } else {
            $fieldsBuilder = $allFieldsBuilder;
            $this->fields = $this->allFields;
        };

        foreach ($this->fields as $field) {
            if (($this->type === 'opened' && $field->for_opened) ||
                ($this->type === 'closed' && $field->for_closed)) {
                if ($field->type === 'string') {
                    $this->filters[] = AllowedFilter::custom($field->alias, new StringFilter, $field->property);
                } else if ($field->type === 'number') {
                    $this->filters[] = AllowedFilter::custom($field->alias, new NumberFilter, $field->property);
                } else if ($field->type === 'date') {
                    $this->filters[] = AllowedFilter::custom($field->alias, new DateFilter, $field->property);
                } else if ($field->type === 'currency_number') {
                    $this->filters[] = AllowedFilter::custom($field->alias, new CurrencyNumberFilter, $field->property);
                }
                $this->sorts[] = $field->alias;

                $this->fieldList[] = $field->property . ' as ' . $field->alias;
            }
        }

        $this->removeExcessSorts($request);
        $this->removeExcessFilters($request);
    }

    protected function formViewData($query, $fields)
    {
        $res = [];

        foreach ($query as $item) {

            foreach ($fields as $field) {
                $alias = $field->alias;

                $resItem[$field->id] = $item->$alias;
            }

            if ($item[1] === 10) {
                dd($item);
            }

            $resItem['exchange_rates'] = $this->processCurrencyNumbers($resItem);

            $this->transferCurrency($resItem, $item->currency_id);

            $res[] = $resItem;
        }

        return $res;
    }

    protected function allFieldsBuilder()
    {
        if ($this->page_id === 'products') {
            if ($this->type !== 'opened' && $this->type !== 'closed') {
                $this->type = 'opened';
            }

            if ($this->type === 'closed') {
                $allFieldsBuilder = AnalyticsFields::where('page_id', $this->page_id)->where('for_closed', '=', 1);
                $this->allFields = $allFieldsBuilder->get();
            } else if ($this->type === 'opened') {
                $allFieldsBuilder = AnalyticsFields::where('page_id', $this->page_id)->where('for_opened', '=', 1);
                $this->allFields = $allFieldsBuilder->get();
            }
        } else {
            $allFieldsBuilder = AnalyticsFields::where('page_id', $this->page_id);
            $this->allFields = $allFieldsBuilder->get();
        }

        return $allFieldsBuilder;
    }

    protected function removeExcessFilters(Request &$request)
    {
        $filters = $request->get('filter');

        if ($filters) {
            $allowedSorts = $this->fields->pluck('alias')->toArray();

            foreach ($filters as $alias => $filter) {
                if (!in_array($alias, $allowedSorts)) {
                    unset($filters[$alias]);
                }
            }

            if ($filters) {
                $request->merge(['filter' => $filters]);
            } else {
                unset($request['filter']);
            }
        }
    }

    protected function removeExcessSorts(Request &$request)
    {
        $sorts = $request->get('sort');
        if ($sorts) {
            $sorts = explode(',', $sorts);
            $allowedSorts = $this->fields->pluck('alias')->toArray();

            foreach ($sorts as $i => $sort) {
                $sort = ltrim($sort, '-');

                if (!in_array($sort, $allowedSorts)) {
                    unset($sorts[$i]);
                }
            }

            $request->merge(['sort' => implode(',', $sorts)]);
        }
    }

    public function processCurrencyNumbers(&$viewRow)
    {
        $currencies = Currency::where('cur_id', '!=', 0)->pluck('cur_id')->toArray();

        $createdAt = $viewRow[AnalyticsFields::where('page_id', $this->page_id)
            ->where('alias', '=', 'created_at')
            ->first()
            ->id]
            ->format('Y-m-d');

        $exchangeRates = ExchangeRate::whereIn('cur_id', $currencies)->where('date', '=', $createdAt)->get();

        $result = [];
        foreach ($exchangeRates as $exchangeRate) {
            $result[$exchangeRate->cur_id] = $exchangeRate->value;
        }

        return [0 => '1'] + $result;//, [0 => '1']);
    }

    public function transferCurrency(&$viewRow, $currencyID) //$currencyID = tenders.currency_id
    {
        $exchangeRates = $viewRow['exchange_rates'];
        $tenderCurrency = Currency::find($currencyID);

        foreach ($this->currencyFields as $currencyFieldID) {
            $fieldValue = $viewRow[$currencyFieldID];

            if ($viewRow[1] === 10) {
//                dd([$fieldValue]);
            }

            $viewRow[$currencyFieldID] = [];
            if ($fieldValue == null) {
                foreach ($exchangeRates as $cur_id => $value) {
                    $viewRow[$currencyFieldID][$cur_id] = 0;
                }

            } else {
                foreach ($exchangeRates as $cur_id => $value) {
                    //$cur_id = tender.currency.cur_id
                    if ($tenderCurrency->cur_id === $cur_id) {
                        $viewRow[$currencyFieldID][$cur_id] = $fieldValue;

                    } else {
                        $bynValue = $fieldValue * $exchangeRates[$tenderCurrency->cur_id] / Currency::where('cur_id', $tenderCurrency->cur_id)->first()->scale;
                        if ($cur_id !== 0) {

//                            if ($viewRow[1] === 10) {
//
//                                dd([
//                                    'calcValue' => $bynValue / $exchangeRates[$cur_id] * Currency::where('cur_id', $cur_id)->first()->scale,
//                                    'bynValue' => $bynValue
//                                ]);
//                            }

                            $viewRow[$currencyFieldID][$cur_id] =
                                round($bynValue / $exchangeRates[$cur_id] * Currency::where('cur_id', $cur_id)->first()->scale, 2);

                        } else {
                            $viewRow[$currencyFieldID][$cur_id] = round($bynValue, 2);
                        }
                    }
                }
            }
        }

        if ($viewRow[1] === 10) {
//            dd($viewRow);
        }
    }
}
