<?php

namespace App\Http\Filters;

use App\Models\Currency;
use App\Models\ExchangeRate;
use Carbon\Carbon;
use Spatie\QueryBuilder\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

class CurrencyNumberFilter implements Filter
{
    public function __invoke(Builder $query, $originalValue, string $property)
    {
        $cur_id = request()->get('cur') ?? 0;
        $tenders = clone $query;
        $tenders->select(['tenders.id', 'tenders.created_at', 'tenders.currency_id']);

        $createdAtList = $this->createdAtList($tenders->get());

        $dates = array_keys($createdAtList);
        $rates = ExchangeRate::whereIn('date', $dates)->get();

        if (gettype($originalValue) === 'array' && count($originalValue) === 2) {

            $queryData = $this->formBetweenQueryData($createdAtList, $cur_id, $originalValue);
//            dd($queryData);
            $query->where(function ($subQuery) use ($queryData, $property) {
                foreach ($queryData as $queryItem) {
                    $subQuery->orWhere(function ($subSubQuery) use ($queryItem, $property) {
                        $subSubQuery->orWhereIn('tenders.id', $queryItem['tenders'])
                            ->whereBetween($property, $queryItem['value']);
                    });
                }
            });

        } else if (gettype($originalValue) === 'string') {
            if (preg_match('/[^\d|\wа-яА-Я\(\)\.]+/', $originalValue)) {
                $operation = preg_replace('/[\d|\wа-яА-Я\(\)\.]+/', '', $originalValue);
                $number = preg_replace('/[^\d|\wа-яА-Я\(\)\.]+/', '', $originalValue);

                $queryData = $this->formQueryData($createdAtList, $cur_id, $number);

                $query->where(function ($subQuery) use ($queryData, $property, $operation) {
                    foreach ($queryData as $queryItem) {
                        $subQuery->orWhere(function ($subSubQuery) use ($queryItem, $property, $operation) {
                            $subSubQuery->orWhereIn('tenders.id', $queryItem['tenders'])
                                ->where($property, $operation, $queryItem['value']);
                        });
                    }
                });

            } else {
                $queryData = $this->formQueryData($createdAtList, $cur_id, $originalValue);


                $query->where(function ($subQuery) use ($queryData, $property) {
                    foreach ($queryData as $queryItem) {
                        $subQuery->orWhere(function ($subSubQuery) use ($queryItem, $property) {
                            $subSubQuery->orWhereIn('tenders.id', $queryItem['tenders'])
                                ->where($property, '=', $queryItem['value']);
                        });
                    }
                });
            }

//            dd(vsprintf(str_replace(['?'], ['\'%s\''], $query->toSql()), $query->getBindings()));
//            dd($rawSql);
        }
    }

    public function getExchangeRate($cur_id, $date)
    {
        $exchangeRate = ExchangeRate::where('date', '=', Carbon::parse($date)->format('Y-m-d'))
            ->where('cur_id', '=', $cur_id)->first();

        if ($exchangeRate === null) {
            $exchangeRate = 1;
        } else {
            $exchangeRate = $exchangeRate->value;
        }

        return $exchangeRate;
    }

    public function transferToBYN($cur_id, $date, $value)
    {
        $exchangeRate = $this->getExchangeRate($cur_id, $date);

        return round((double)$value * $exchangeRate
            / Currency::where('cur_id', $cur_id)->first()->scale, 2);
    }

    public function transferFromBYN($cur_id, $date, $value)
    {
        $exchangeRate = $this->getExchangeRate($cur_id, $date);

        return round((double)$value / $exchangeRate
            * Currency::where('cur_id', $cur_id)->first()->scale, 2);
    }

    public function doubleTransfer($cur_to, $cur_from, $date, $value)
    {
        $firstValue = $this->transferToBYN($cur_from, $date, $value);
        $secondValue = $this->transferFromBYN($cur_to, $date, $firstValue);

        $exchangeRateFrom = $this->getExchangeRate($cur_from, $date);
        $exchangeRateTo = $this->getExchangeRate($cur_to, $date);

//        $first = $value / ($exchangeRateTo * $exchangeRateFrom);
//        dd([
//            'from' => $cur_from,
//            'to' => $cur_to,
//            'date' => $date,
//            'value' => $value,
//            'firstVal' => $firstValue,
//            'secondVal' => $secondValue,
//            'rateFrom' => $exchangeRateFrom,
//            'rateTo' => $exchangeRateTo,
//            'test' => $first,
//        ]);
        return round($secondValue, 2);
//        return $secondValue;
    }

    public function createdAtList($tenders)
    {
        $list = [];

        foreach ($tenders as $tender) {
            $created_at = Carbon::parse($tender->created_at)->format('Y-m-d');
            $list[$created_at][$tender->currency_id][] = $tender->id;
        }

        return $list;
    }

    public function formQueryData($createdAtList, $cur_id, $originalValue)
    {
        $queryData = [];
        $requestCurrencyID = Currency::where('cur_id', '=', $cur_id)->first()->id;

        foreach ($createdAtList as $date => $listItem) {
            foreach ($listItem as $currency_id => $tenderIDList) {
                $value = 0;
                //in tenders_ids every element is an array with tender IDs grouped by currency_id
                if ($currency_id === $requestCurrencyID) {                      //-- no transfer
                    $value = $originalValue;

                } else if ($currency_id == 1 || $requestCurrencyID == 1) {      //-- single transfer
                    if ($currency_id == 1) { //from BYN to USD
                        $value = $this->transferToBYN($cur_id, $date, $originalValue);
                    } else {
                        $value = $this->transferFromBYN(Currency::find($currency_id)->cur_id, $date, $originalValue);
                    }

                } else {                                                        //-- double transfer
                    $value = $this->doubleTransfer(Currency::find($currency_id)->cur_id, $cur_id, $date, $originalValue);
                }

                $queryData[] = [
                    'value' => $value,
                    'tenders' => $tenderIDList,
                ];
            }
        }

        return $queryData;
    }

    public function formBetweenQueryData($createdAtList, $cur_id, $originalValue)
    {
        $queryData = [];
        $requestCurrencyID = Currency::where('cur_id', '=', $cur_id)->first()->id;
//dd($originalValue);
        foreach ($createdAtList as $date => $listItem) {
            foreach ($listItem as $currency_id => $tenderIDList) {
                $value = [];
//                dd([$currency_id, $requestCurrencyID]);
                //in tenders_ids every element is an array with tender IDs grouped by currency_id
                if ($currency_id === $requestCurrencyID) {                      //-- no transfer
                    $value = $originalValue;

                } else if ($currency_id == 1 || $requestCurrencyID == 1) {      //-- single transfer
                    if ($currency_id == 1) { //from BYN to USD
                        $value[0] = $this->transferToBYN($cur_id, $date, $originalValue[0]);
                        $value[1] = $this->transferToBYN($cur_id, $date, $originalValue[1]);
                    } else {
                        $value[0] = $this->transferFromBYN(Currency::find($currency_id)->cur_id, $date, $originalValue[0]);
                        $value[1] = $this->transferFromBYN(Currency::find($currency_id)->cur_id, $date, $originalValue[1]);
                    }

                } else {                                                        //-- double transfer
                    $value[0] = $this->doubleTransfer(Currency::find($currency_id)->cur_id, $cur_id, $date, $originalValue[0]);
                    $value[1] = $this->doubleTransfer(Currency::find($currency_id)->cur_id, $cur_id, $date, $originalValue[1]);
                }

                $queryData[] = [
                    'value' => $value,
                    'tenders' => $tenderIDList,
                ];
            }
        }

        return $queryData;
    }

//        dd($this->transferFromBYN(431, '2023-09-28', 1399278.38));

//        dd([
//            $this->transferFromBYN(431, '2023-09-28', 1399278.38),
//            $this->transferToBYN(431, '2023-09-28', 428005.5)
//        ]);
//        dd($this->transferFromBYN(431, '2023-09-28', 1399278.38));

//        dd($queryData);

}
