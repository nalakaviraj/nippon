<?php

namespace App\Ecommerce\Product\FormSegments\General;

use App\Ecommerce\Product\FormSegments\Forms\Input;
use App\Ecommerce\Product\FormSegments\General\FormGroup\PriceGroup;
use App\Ecommerce\Product\FormSegments\General\FormGroup\TaxGroup;
use App\Ecommerce\Product\Product;

class PriceTaxAndProduct extends General implements GeneralFields
{
    public function fields()
    {
        $productDetails = Product::$details;

        return array_merge(
            [
                (new Input())
                    ->name('product_url')
                    ->type('url')
                    ->label('Product URL')
                    ->value($productDetails?->product_url)
                    ->validation(['required']),

                (new Input())
                    ->name('button_text')
                    ->type('text')
                    ->value($productDetails?->button_text)
                    ->label('Button Text')
                    ->validation(['required'])
                    ->hr(true),

           
            ],
            (new PriceGroup())->fields(),
            (new TaxGroup())->fields()
        );
    }
}
