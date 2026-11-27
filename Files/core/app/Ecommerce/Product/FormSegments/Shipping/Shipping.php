<?php

namespace App\Ecommerce\Product\FormSegments\Shipping;

use App\Ecommerce\Product\Store\ShippingStore;
use App\Ecommerce\Product\Traits\ConstructAlert;
use App\Ecommerce\Product\Traits\SegmentMeta;

class Shipping
{
    use ConstructAlert, SegmentMeta;

    public $title = 'Shipping';
    public $view = 'admin.product.form.shipping';
    public $productStoreManager = ShippingStore::class;
}
