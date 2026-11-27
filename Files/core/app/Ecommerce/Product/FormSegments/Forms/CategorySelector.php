<?php

namespace App\Ecommerce\Product\FormSegments\Forms;

use App\Ecommerce\Product\Product;
use App\Ecommerce\Product\Store\CategoryStore;
use App\Ecommerce\Product\Traits\SegmentMeta;

class CategorySelector
{
    use SegmentMeta;

    public $title = 'Categories';
    public $view = 'admin.product.form.categories';
    public $productStoreManager = CategoryStore::class;

    public function fields()
    {
        $productDetails = Product::$details;
        return [];
    }
}
