<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProduct extends Model
{
    protected $table = 'company_products';

    protected $fillable = [
        'name',
        'parent',
        'xml_id',
        'category_id',
        'feature'
    ];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'company_product_product');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
