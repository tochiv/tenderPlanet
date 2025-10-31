<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExchangeRate extends Model
{
    public $timestamps = false;

    public $fillable = [
        'cur_id',
        'date',
        'value'
    ];

    public function currency(){
        return $this->belongsTo(Currency::class, 'cur_id', 'cur_id');
    }
}
