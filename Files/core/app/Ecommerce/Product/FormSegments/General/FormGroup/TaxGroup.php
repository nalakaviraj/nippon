<?php

namespace App\Ecommerce\Product\FormSegments\General\FormGroup;

use App\Constants\Status;
use App\Ecommerce\Product\FormSegments\Forms\Select;
use App\Ecommerce\Product\FormSegments\Forms\Toggle;
use App\Ecommerce\Product\Product;
use App\Models\Tax;

class TaxGroup
{
    public function fields()
    {
        $taxes = Tax::where('status', Status::ENABLE)->get();
        $productDetails = Product::$details;
        return [
            (new Select())
                ->name('tax_status')
                ->type(null)
                ->label('Tax Status')
                ->validation(['nullable', 'in:taxable,tax_free'])
                ->options([
                    'taxable'          => 'Taxable',
                    'tax_free'         => 'Tax Free',
                ])
                ->info('Define whether the product is taxable or not.')
                ->value($productDetails?->tax_status),

            (new Select())
                ->name('tax_class')
                ->type(null)
                ->label('Tax Class')
                ->validation(['required_if:tax_status,taxable', 'in:' . $taxes->pluck('id')->implode(',')])
                ->dependsOn('tax_status|change:taxable')
                ->options($taxes->pluck('name', 'id'))
                ->info('Choose a tax class for this product. Tax classes are used to apply different tax rates specific to certain types of product.')
                ->value($productDetails?->tax_class),


            (new Toggle())
                ->name('show_tax')
                ->type(null)
                ->label('Show Tax')
                ->validation(['nullable'])
                ->value($productDetails?->show_tax)
                ->dependsOn('tax_status|change:taxable')
                ->info('Show tax amount on the product details page.'),
        ];
    }
}
