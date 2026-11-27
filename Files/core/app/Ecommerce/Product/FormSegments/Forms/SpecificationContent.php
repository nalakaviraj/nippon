<?php

namespace App\Ecommerce\Product\FormSegments\Forms;

use App\Ecommerce\Product\Product;
use App\Ecommerce\Product\Store\SpecificationStore;
use App\Ecommerce\Product\Traits\SegmentMeta;

class SpecificationContent
{
    use SegmentMeta;

    public $title = 'Specification';
    public $view = 'admin.product.form.specification';
    public $productStoreManager = SpecificationStore::class;

    public function fields()
    {
        return [];
    }
}
