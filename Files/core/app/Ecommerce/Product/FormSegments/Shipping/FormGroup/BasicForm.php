<?php

namespace App\Ecommerce\Product\FormSegments\Shipping\FormGroup;

use App\Ecommerce\Product\FormSegments\Forms\Input;
use App\Ecommerce\Product\FormSegments\Forms\Select;
use App\Ecommerce\Shipping\Shipping;
use App\Ecommerce\Product\Product;
use App\Models\ShippingClass;

class BasicForm
{
    public function fields()
    {
        $shippingClass = ShippingClass::active()->get();
        $productDetails = Product::$details;
        return [
            (new Input())
                ->name('weight')
                ->type('number')
                ->label('Weight')
                ->validation(['nullable', 'numeric', 'min:0'])
                ->value($productDetails?->weight),

            (new Input())
                ->name('length')
                ->type('number')
                ->label('Length')
                ->validation(['nullable', 'numeric', 'min:0'])
                ->value($productDetails?->length),

            (new Input())
                ->name('width')
                ->type('number')
                ->label('Width')
                ->validation(['nullable', 'numeric', 'min:0'])
                ->value($productDetails?->width),

            (new Input())
                ->name('height')
                ->type('number')
                ->label('Height')
                ->validation(['nullable', 'numeric', 'min:0'])
                ->value($productDetails?->height),

            (new Select())
                ->name('shipping_class')
                ->type(null)
                ->label('Shipping Class')
                ->validation(['required', 'in:' . implode(',', $shippingClass->pluck('id')->toArray())])
                ->options($shippingClass->pluck('name', 'id')->toArray())
                ->value($productDetails?->shipping_class),
        ];
    }
}
