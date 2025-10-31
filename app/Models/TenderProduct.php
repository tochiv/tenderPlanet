<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TenderProduct extends Model
{
    protected $fillable = [
        'quantity',
        'unit',
        'unit_price',
        'total_price',
        'tender_id',
        'product_id',
        'feature',
        'property_id',
        'structure_id',
        'coating_id',
        'material_id',
        'group_id',
        'company_product_id'
    ];

    protected $table = 'tender_product';

    public function companyProduct()
    {
        return $this->belongsTo(CompanyProduct::class, 'company_product_id');
    }

    public function tenders()
    {
        return $this->hasMany(Tender::class,'tender_id', 'id');
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'product_id', 'id');
    }

    public function getName($productId)
    {
        return Product::query()
            ->select('name')
            ->where('id', '=', $productId)
            ->value('name');
    }

    public function getCode($productId)
    {
        return Product::query()
            ->select('code')
            ->where('id', '=', $productId)
            ->value('code');
    }
}
