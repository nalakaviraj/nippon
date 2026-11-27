<?php

namespace App\Ecommerce\Product\FormSegments\LinkedProduct;

use App\Ecommerce\Product\FormSegments\Forms\Input;
use App\Ecommerce\Product\FormSegments\Forms\Select;
use App\Ecommerce\Product\Product;
use App\Models\Product as ProductModel;

class UpsellAndCrossSell extends LinkedProduct implements LinkedProductFields
{
    public function fields()
    {
        $productDetails = Product::$details;

        $upSellsOptions = $productDetails?->productUpSells?->pluck('linkedProduct.name', 'linkedProduct.id')->toArray() ?? [];
        $upSellsValues  = collect($upSellsOptions)->keys()->toArray();

        $crossSellsOptions = $productDetails?->productCrossSells?->pluck('linkedProduct.name', 'linkedProduct.id')->toArray() ?? [];
        $crossSellsValues  = collect($crossSellsOptions)->keys()->toArray();

        return [
            (new Select())
                ->name('up_sell_product_id[]')
                ->type(null)
                ->label('Up-sell Product')
                ->validation(['nullable'])
                ->options($upSellsOptions)
                ->selectTwo(true)
                ->multiple(true)
                ->info('Upsells are recommended products that are more expensive or of higher quality than the current product')
                ->value($upSellsValues),

            (new Select())
                ->name('cross_sell_product_id[]')
                ->type(null)
                ->label('Cross-sell Product')
                ->validation(['nullable'])
                ->options($crossSellsOptions)
                ->selectTwo(true)
                ->value($crossSellsValues)
                ->multiple(true)
                ->info('Cross-sells are products suggested based on the current product'),

            (new Input())
                ->name('up_sell_quantity')
                ->type('number')
                ->label('Up-sell Quantity')
                ->validation(['nullable'])
                ->value($productDetails?->up_sell_quantity)
                ->info('How many up-sell products to suggest in the frontend'),

            (new Input())
                ->name('cross_sell_quantity')
                ->type('number')
                ->label('Cross-sell Quantity')
                ->validation(['nullable'])
                ->value($productDetails?->cross_sell_quantity)
                ->info('How many cross-sell products to suggest in the frontend')
        ];
    }
}
