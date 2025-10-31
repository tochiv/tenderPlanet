<?php

namespace App\Http\Filters;

use Spatie\QueryBuilder\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

class DateFilter implements Filter
{
    public function __invoke(Builder $query, $value, string $property)
    {
        if (gettype($value) === 'array' && count($value) === 2) {
            if (date($value[0]) > date($value[1])) {
                $value = array_reverse($value);
            }

            $query->whereBetween($property, $value);

        } else if (gettype($value) === 'string') {

            if (preg_match('/[^\d|\wа-яА-Я\(\)\.]+/', $value[0])) {
                $operation = $value[0];

                if ($operation === '<' || $operation === '>') {
                    $date = ltrim($value, $operation);
                    $query->whereDate($property, $operation, $date);
                }

            } else {
                $query->whereDate($property, $value);
            }
        }
    }
}
