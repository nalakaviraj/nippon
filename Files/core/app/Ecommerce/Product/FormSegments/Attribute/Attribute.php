<?php

namespace App\Ecommerce\Product\FormSegments\Attribute;

use App\Ecommerce\Product\Store\AttributeStore;
use App\Ecommerce\Product\Traits\ConstructAlert;

class Attribute
{
    use ConstructAlert;

    public $title = 'Attribute';
    public $view = 'admin.product.form.attribute';
    public $productStoreManager = AttributeStore::class;

    public function getIcon()
    {
        return view('admin.product.icons.segments.attribute');
    }

}
