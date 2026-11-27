<?php

namespace App\Ecommerce\Product\FormSegments\Variation;

use App\Ecommerce\Product\FormSegments\Forms\MediaContent;
use App\Ecommerce\Product\Store\VariationStore;
use App\Ecommerce\Product\FormSegments\Variation\VariationSegment\GeneralSegment;
use App\Ecommerce\Product\FormSegments\Variation\VariationSegment\InventorySegment;
use App\Ecommerce\Product\Traits\ConstructAlert;
use App\Ecommerce\Product\Traits\SegmentMeta;

class Variation
{
    use ConstructAlert, SegmentMeta;
    public $title = 'Variation';
    public $view = 'admin.product.form.variation';
    public $productStoreManager = VariationStore::class;
    public function variationSegments()
    {
        return [
            new GeneralSegment(),
            new InventorySegment(),
            new MediaContent()
        ];
    }
}
