<?php

namespace App\Http\Controllers\Analytics;

use App\Http\Controllers\Controller;
use App\Models\AnalyticsFields;
use App\Models\Tender;
use Illuminate\Support\Facades\DB;
use Spatie\QueryBuilder\QueryBuilder;
use Symfony\Component\HttpFoundation\Request;

class AuctionsController extends Controller
{
    public function index(Request $request, $page_id)
    {
        //orderByRaw might be useful later
        $page = $request->get('page');
        if (!$page) $page = 5;
        $filter = json_decode($request->get('filter'));
//        $filterEncoded = json_encode(
//            [
//                [
//                    'property' => 'date_start',
//                    'params' => ['2003-11-14', '2025-01-01']
//                ],
//                [
//                    'property' => 'date_end',
//                    'params' => ['2023-10-17']
//                ],
//                [
//                    'property' => 'price_total',
//                    'params' => ['>600000']
//                ]
//            ]
//        );
        //?filter=[{"property":"date_start","params":["2003-11-14","2025-01-01"]},{"property":"date_end","params":["2023-10-17"]},{"property":"price_total","params":[">600000"]}]
        $fieldsBuilder = AnalyticsFields::where('page_id', $page_id);
        $fields = $fieldsBuilder->get();

        $modelName = 'App\Models\\' . $fieldsBuilder->first()->model;
        $model = new $modelName;
        $table = $model->getTable();
        $builder = DB::table($table);

        //filters=[{"id":"8","params":["2023-10-01",%20"2023-10-30"]},%20{"id":"9",%20"params":["283239"]}]

        $this->filter($builder, $filter);
        $viewData = $this->formViewData($page_id, $builder->forPage(1, $page));
        return view('analytics.tenders', ['tenders' => $viewData, 'fields' => $fields]);
    }

    public function formViewData($page_id, $builder)
    {
        $fields = AnalyticsFields::where('page_id', $page_id)->get();

        $modelName = 'App\Models\\' . $fields[0]->model;
        $model = new $modelName;

        $res = [];

        foreach ($builder->get() as $item) {
            foreach ($fields as $field) {
//                $viewString = '';
//                if ($field->property) {
//                    $viewString = $field->property;
//                }
//
//                if ($field->calc_method) {
//                    if (strlen($viewString)) {
//                        $viewString = '-' . $viewString;
//                    }
//                    $viewString = $field->calc_method . $viewString;
//                }
//
//                if ($field->foreign_model_method) {
//                    if (strlen($viewString)) {
//                        $viewString = '-' . $viewString;
//                    }
//                    $viewString = $field->foreign_model_method . $viewString;
//                }

                $prop = $field->property;
                $foreignMethod = $field->foreign_model_method;
                $calcMethod = $field->calc_method;

                $item = $model::find($item->id);
                if ($foreignMethod && method_exists($item, $foreignMethod) && $item->$foreignMethod) {
                    if ($calcMethod && method_exists($item, $calcMethod)) {
                        $resItem[$field->id] = $item->$foreignMethod->first()->$calcMethod();
                    } else {
                        $resItem[$field->id] = $item->$foreignMethod->first()->$prop;
                    }
                } else if ($calcMethod && method_exists($item, $calcMethod)) {
                    $resItem[$field->id] = $item->$calcMethod();
                } else if ($prop) {
                    $resItem[$field->id] = $item->$prop;
                } else {
                    $resItem[$field->id] = '';
                }
            }
            $res[] = $resItem;
        }
        return $res;
    }

    public function filter(&$builder, $filters)
    {
        foreach ($filters as $filter) {
            $field = AnalyticsFields::find($filter->id);

            $foreignMethod = $field->foreign_model_method;
            $calcMethod = $field->calc_method;
            if ($foreignMethod || $calcMethod || !$filter) {
//                return;

                if ($foreignMethod) {
                    DB::table('tenders')
                        ->join($foreignMethod, '')
                        ->where();
                }
            }
//        $item = $model::find($item->id);
//        if ($foreignMethod && method_exists($item, $foreignMethod) && $item->$foreignMethod) {
//            if ($calcMethod && method_exists($item, $calcMethod)) {
//                $resItem[$viewString] = $item->$foreignMethod->first()->$calcMethod();
//            } else {
//                $resItem[$viewString] = $item->$foreignMethod->first()->$prop;
//            }
//        } else if ($calcMethod && method_exists($item, $calcMethod)) {
//            $resItem[$viewString] = $item->$calcMethod();
//        } else if ($prop) {
//            $resItem[$viewString] = $item->$prop;
//        } else {
//            $resItem[$viewString] = '';
//        }
            ///->where(function (Builder $query) {
            //            return $query->where('active', 1)
            //                         ->orWhere('votes', '>=', 100);
            //        })

            switch ($field->type) {
                case 'date':
                    $this->dateFilter($builder, $filter, $field);
                    break;
                case 'number':
                    $this->numberFilter($builder, $filter, $field);
                    break;
                case 'string':
                    $this->stringFilter($builder, $filter, $field);
                    break;
            }
        }
    }

    public function dateFilter(&$builder, $filter, $field)
    {
        $params = $filter->params;
        if (!$params) return;
        if (count($params) === 2) {
            $builder = $builder->whereBetween($field->property, $params);
        } else if (count($params) === 1) {
            $builder = $builder->whereDate($field->property, '=', $params[0]);
        }
    }

    public function numberFilter(&$builder, $filter, $field)
    {
        $params = $filter->params;
        if (!$params) return;
        if (count($params) === 2) {
            $builder = $builder->whereBetween($field->property, $params);
        } else if (count($params) === 1) {
            if (preg_match('/[^\d|\wа-яА-Я\(\)\.]+/', $params[0])) {
                $operation = preg_replace('/[\d|\wа-яА-Я\(\)\.]+/', '', $params[0]);
                $number = preg_replace('/[^\d|\wа-яА-Я\(\)\.]+/', '', $params[0]);

                $builder = $builder->where($field->property, $operation, $number);
            } else {
                $builder = $builder->where($field->property, '=', $params[0]);
            }
        }
    }

    public function stringFilter(&$builder, $filter, $field)
    {
        $params = $filter->params;
        if (!$params) return;
        $builder = $builder->where($field->property, 'like', '%' . $params[0] . '%');
    }
}
