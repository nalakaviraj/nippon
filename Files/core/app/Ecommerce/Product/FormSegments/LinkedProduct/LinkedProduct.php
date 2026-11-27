<?php

namespace App\Ecommerce\Product\FormSegments\LinkedProduct;

use App\Ecommerce\Product\Store\LinkedProductStore;
use App\Ecommerce\Product\Traits\ConstructAlert;
use App\Ecommerce\Product\Traits\SegmentMeta;

class LinkedProduct
{
    use ConstructAlert, SegmentMeta;
    public $title = 'Linked Product';
    public $view = 'admin.product.form.linked_products';
    public $productStoreManager = LinkedProductStore::class;
}
