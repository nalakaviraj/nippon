<?php

namespace App\Ecommerce\Product\FormSegments\Variation\VariationSegment;

use App\Ecommerce\Product\FormSegments\Forms\Input;
use App\Ecommerce\Product\FormSegments\Forms\Select;
use App\Ecommerce\Product\Product;
use App\Models\ShippingClass;

class ShippingSegment
{
    public $title = 'Shipping';
    public $view = 'admin.product.form.variation.shipping';

    public function segmentFields($attribute_values = null)
    {
        $shippingClass = ShippingClass::active()->get();

        $productDetails = Product::$details;

        $theVariant = null;

        if($productDetails) {
            $theVariant = $productDetails->variations->where('attribute_values', $attribute_values)->first();
        }
        return [
            (new Input())
                ->name('weight[]')
                ->type('number')
                ->label('Weight')
                ->validation(['nullable', 'numeric', 'min:0'])
                ->value($theVariant?->weight),

            (new Input())
                ->name('length[]')
                ->type('number')
                ->label('Length')
                ->validation(['nullable', 'numeric', 'min:0'])
                ->value($theVariant?->length),

            (new Input())
                ->name('width[]')
                ->type('number')
                ->label('Width')
                ->validation(['nullable', 'numeric', 'min:0'])
                ->value($theVariant?->width),

            (new Input())
                ->name('height[]')
                ->type('number')
                ->label('Height')
                ->validation(['nullable', 'numeric', 'min:0'])
                ->value($theVariant?->height),

            (new Select())
                ->name('shipping_class[]')
                ->type(null)
                ->label('Shipping Class')
                ->validation(['required', 'in:' . implode(',', $shippingClass->pluck('id')->toArray())])
                ->options($shippingClass->pluck('name', 'id')->toArray())
                ->value($theVariant?->shipping_class),
        ];
    }
}
