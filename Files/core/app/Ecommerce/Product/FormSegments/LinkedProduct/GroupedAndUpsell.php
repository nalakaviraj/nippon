<?php

namespace App\Ecommerce\Product\FormSegments\LinkedProduct;

use App\Ecommerce\Product\FormSegments\Forms\Select;
use App\Ecommerce\Product\Product;
use App\Models\Product as ProductModel;

class GroupedAndUpsell extends LinkedProduct implements LinkedProductFields
{
    public function fields()
    {
        $productDetails   = Product::$details;
        $groupeProductIds = $productDetails?->groupedProducts?->pluck('grouped_product_id')?->values()?->toArray() ?? [];
        $options          = ProductModel::whereIn('id', $groupeProductIds)->pluck('name', 'id')->toArray();
        $productUpSellIds = $productDetails?->productUpSells?->pluck('up_sell_product_id')?->values()?->toArray() ?? [];
        $options1         = ProductModel::whereIn('id', $productUpSellIds)->pluck('name', 'id')->toArray();

        return [
            (new Select())
                ->name('grouped_product_id[]')
                ->type(null)
                ->label('Grouped Product')
                ->validation(['required', 'exists:products,id'])
                ->options($options)
                ->selectTwo(true)
                ->multiple(true)
                ->value($groupeProductIds)
                ->info('Select the products to be included in this group.'),

            (new Select())
                ->name('up_sell_product_id[]')
                ->type(null)
                ->label('Up-sell Product')
                ->validation(['nullable', 'exists:products,id'])
                ->options($options1)
                ->selectTwo(true)
                ->value($productUpSellIds)
                ->multiple(true)
                ->info('Upsells are recommended products that are more expensive or of higher quality than the current product.'),
        ];
    }
}
