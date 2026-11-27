<?php

namespace App\Ecommerce\Product\FormSegments\Inventory;

use App\Ecommerce\Product\FormSegments\Forms\Input;
use App\Ecommerce\Product\Product;

class OnlySku extends Inventory implements InventoryFields
{
    public function fields()
    {
        $productDetails = Product::$details;

        return [
            (new Input())
                ->name('sku')
                ->type('text')
                ->label('SKU')
                ->validation(['required'])
                ->value($productDetails?->sku)

        ];
    }
}
