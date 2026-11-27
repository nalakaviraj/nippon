<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductCrossSell extends Model
{
    protected $fillable = ['product_id', 'cross_sell_product_id'];

    public function linkedProduct()
    {
        return $this->belongsTo(Product::class, 'cross_sell_product_id');
    }
}
