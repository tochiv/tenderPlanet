<?php

namespace App\Http\Filters;

use Spatie\QueryBuilder\Filters\Filter;
use Illuminate\Database\Eloquent\Builder;

class NumberFilter implements Filter
{
    public function __invoke(Builder $query, $value, string $property)
    {
        if (gettype($value) === 'array' && count($value) === 2) {
            $query->whereBetween($property, $value);

        } else if (gettype($value) === 'string') {
            if (preg_match('/[^\d|\wа-яА-Я\(\)\.]+/', $value)) {

                $operation = preg_replace('/[\d|\wа-яА-Я\(\)\.]+/', '', $value);
                $number = preg_replace('/[^\d|\wа-яА-Я\(\)\.]+/', '', $value);

                $query->where($property, $operation, $number);

            } else {
                $query->where($property, $value);
            }
        }
    }
}
