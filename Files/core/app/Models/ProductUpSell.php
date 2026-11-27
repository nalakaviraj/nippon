<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductUpSell extends Model
{
    protected $fillable = ['product_id', 'up_sell_product_id'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function linkedProduct()
    {
        return $this->belongsTo(Product::class, 'up_sell_product_id');
    }
}
