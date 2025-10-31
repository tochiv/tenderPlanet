<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    use HasFactory;

    protected $fillable = [
        'feature',
        'tender_id',
        'product_id',
        'quantity',
        'price',
        'lot_id'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function tender()
    {
        return $this->belongsTo(Tender::class);
    }
}
