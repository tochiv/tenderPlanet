<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TempProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'amount',
        'unit',
        'unit_price',
        'total_price',
        'tender_id'
    ];

    public function tender()
    {
        return $this->belongsTo(Tender::class, 'tender_id');
    }
}
