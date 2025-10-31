<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'code',
        'name',
        'feature'
    ];

    public function tenders()
    {
        return $this->belongsToMany(Tender::class, 'tender_product');
    }

    public function companyProducts()
    {
        return $this->belongsToMany(CompanyProduct::class, 'company_product_product');
    }

    public function features()
    {
        return $this->hasMany(Feature::class);
    }
}
