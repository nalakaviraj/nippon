<?php

namespace App\Ecommerce\Product\FormSegments\General;

use App\Ecommerce\Product\Store\GeneralStore;
use App\Ecommerce\Product\Traits\ProductInfo;
use App\Ecommerce\Product\Traits\ConstructAlert;
use App\Ecommerce\Product\Traits\SegmentMeta;

abstract class General
{
// use ConstructAlert;
   use ProductInfo, SegmentMeta;

   public $title = 'General';
   public $view = 'admin.product.form.general';
   public $productStoreManager = GeneralStore::class;
}
