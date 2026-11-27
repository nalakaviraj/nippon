<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductGrouped extends Model {
    protected $guarded = ['id'];

    public function product() {
        return $this->belongsTo(Product::class);
    }

    public function groupedProduct() {
        return $this->belongsTo(Product::class, 'grouped_product_id');
    }
}
