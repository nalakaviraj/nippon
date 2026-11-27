<?php

namespace App\Ecommerce\Product\FormSegments\LinkedProduct;

use App\Ecommerce\Product\FormSegments\Forms\Select;
use App\Ecommerce\Product\Product;
use App\Models\Product as ProductModel;

class OnlyUpsell extends LinkedProduct implements LinkedProductFields
{
    public function fields()
    {
        $productDetails = Product::$details;

        $productUpSellIds = $productDetails?->productUpSells?->pluck('up_sell_product_id')?->values()?->toArray() ?? [];

        $options = ProductModel::whereIn('id', $productUpSellIds)->pluck('name', 'id')->toArray();

        return [
            (new Select())
                ->name('up_sell_product_id[]')
                ->type(null)
                ->label('Up-sell Product')
                ->validation(['required', 'exists:products,id'])
                ->value($productUpSellIds)
                ->options($options)
                ->selectTwo(true)
                ->multiple(true)
                ->info('Upsells are recommended products that are more expensive or of higher quality than the current product.'),

        
        ];
    }
}
