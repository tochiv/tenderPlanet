<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CurrenciesSeeder extends Seeder
{
    private $currenciesData = [
        [
            'cur_id' => 0,
            'abbreviation' => 'BYN',
            'name' => 'Белорусский рубль',
            'name_multi' => 'Белорусских рублей',
            'scale' => 1
        ],
        [
            'cur_id' => 431,
            'abbreviation' => 'USD',
            'name' => 'Доллар США',
            'name_multi' => 'Долларов США',
            'scale' => 1
        ],
        [
            'cur_id' => 456,
            'abbreviation' => 'RUB',
            'name' => 'Российский рубль',
            'name_multi' => 'Российских рублей',
            'scale' => 100
        ],
        [
            'cur_id' => 451,
            'abbreviation' => 'EUR',
            'name' => 'Евро',
            'name_multi' => 'Евро',
            'scale' => 1
        ],
        [
            'cur_id' => 459,
            'abbreviation' => 'KZT',
            'name' => 'Тенге',
            'name_multi' => 'Тенге',
            'scale' => 1000
        ],
        [
            'cur_id' => 458,
            'abbreviation' => 'KGS',
            'name' => 'Сом',
            'name_multi' => 'Сомов',
            'scale' => 100
        ],
        [
            'cur_id' => 500,
            'abbreviation' => 'UZS',
            'name' => 'Узбекский сум',
            'name_multi' => 'Узбекских сумов',
            'scale' => 10000,
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->currenciesData as $item) {
            DB::table('currencies')->insert([
                'abbreviation' => $item['abbreviation'],
                'cur_id' => $item['cur_id'],
                'name' => $item['name'],
                'name_multi' => $item['name_multi'],
                'scale' => $item['scale']
            ]);
        }
    }
}
