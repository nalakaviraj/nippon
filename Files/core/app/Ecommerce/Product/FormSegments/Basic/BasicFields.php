<?php

namespace App\Ecommerce\Product\FormSegments\Basic;

use App\Ecommerce\Product\Store\BasicStore;

abstract class BasicFields
{
   public $title = 'Basic';
   public $view = 'admin.product.form.basic';
   public $productStoreManager = BasicStore::class;
}