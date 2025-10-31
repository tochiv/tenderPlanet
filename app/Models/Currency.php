<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Currency extends Model
{
    use HasFactory;

    protected $fillable = [
        'abbreviation',
        'cur_id',
        'name',
        'name_multi',
        'scale'
    ];

    public function exchangeRates(){
        return $this->hasMany(ExchangeRate::class, 'cur_id', 'cur_id'); //
    }
}
