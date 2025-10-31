<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClosedTenderProducts extends Model
{
    use HasFactory;

    protected $table = 'closed_tender_products';

    protected $fillable = [
        'name',
        'tender_id',
        'type',
        'code',
        'quantity',
        'feature',
        'unit_price',
        'total_price'
    ];

    public function tender()
    {
        return $this->belongsTo(Tender::class);
    }
}
