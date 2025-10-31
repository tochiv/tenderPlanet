<?php

namespace App\Http\Filters;

use App\Models\Tender;
use Spatie\QueryBuilder\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

class StringFilter implements Filter
{
    public function __invoke(Builder $query, $value, string $property)
    {
        if (gettype($value) === 'string') {
            if (preg_match('/[^\d|\wа-яА-Я\(\)\.]+/', $value)) {
                $operation = preg_replace('/[\d|\wа-яА-Я\(\)\.]+/', '', $value);
                $string = preg_replace('/[^\d|\wа-яА-Я\(\)\.]+/', '', $value);

                if ($operation === '$') {
                    $query->where($property, 'like', "%{$string}%");

                } else if ($operation === '!$') {
                    $query->where($property, 'not like', "%{$string}%");

                } else if ($operation === '!') {
                    if ($string === '') {
                        $query->whereNotNull($property)->where($property, '!=', '');

                    } else {
                        $query->where($property, '!=', "%{$string}%");
                    }
                } else if ($operation === '=') {
                    $query->where($property, '=', "%{$string}%");
                }
            } else {

                $query->where($property, '=', $value);
            }
        }
    }


}
