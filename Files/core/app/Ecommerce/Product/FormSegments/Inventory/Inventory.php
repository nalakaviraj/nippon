<?php

namespace App\Ecommerce\Product\FormSegments\Inventory;

use App\Ecommerce\Product\Store\InventoryStore;
use App\Ecommerce\Product\Traits\ConstructAlert;
use App\Ecommerce\Product\Traits\SegmentMeta;

class Inventory
{
    use ConstructAlert, SegmentMeta;

    public $title = 'Inventory';
    public $view = 'admin.product.form.inventory';
    public $productStoreManager = InventoryStore::class;

}
