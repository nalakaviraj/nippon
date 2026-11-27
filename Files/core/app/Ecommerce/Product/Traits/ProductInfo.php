<?php

namespace App\Ecommerce\Product\Traits;

trait ProductInfo {
    public $productDetails = null;

    public function __construct($productDetails = null)
    {
        $this->productDetails = $productDetails;
    }
}