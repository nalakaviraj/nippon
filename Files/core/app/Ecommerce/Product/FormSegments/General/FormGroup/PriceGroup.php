<?php

namespace App\Ecommerce\Product\FormSegments\General\FormGroup;

use App\Ecommerce\Product\FormSegments\Forms\Input;
use App\Ecommerce\Product\FormSegments\Forms\Toggle;
use App\Ecommerce\Product\Product;

class PriceGroup
{
    public function fields($isMulti = false)
    {
        $productDetails = Product::$details;
        return [
            (new Input())
                ->name('regular_price')
                ->type('number')
                ->label('Regular Price')
                ->validation(['nullable', 'numeric', 'min:0'])
                ->value($productDetails?->regular_price),

            (new Input())
                ->name('sale_price')
                ->type('number')
                ->label('Sales Price')
                ->validation(['nullable', 'numeric', 'min:0', 'lt:regular_price'])
                ->value($productDetails?->sale_price),

            (new Toggle())
                ->name('schedule')
                ->type(null)
                ->label('Schedule')
                ->validation(['nullable'])
                ->value($productDetails?->sale_is_scheduled)
                ->info('Does the sell price have a duration?'),

            (new Input())
                ->name('start_time')
                ->type('datetime-local')
                ->label('Start Time')
                ->validation(['required_if:schedule,on', 'nullable'])
                ->dependsOn('schedule|change')
                ->info('Sell price start time')
                ->value($productDetails?->schedule_sale_start),

            (new Input())
                ->name('end_time')
                ->type('datetime-local')
                ->label('End Time')
                ->validation(['required_if:schedule,on', 'nullable', 'after:start_time'])
                ->dependsOn('schedule|change')
                ->info('Sell price end time')
                ->value($productDetails?->schedule_sale_end),
        ];
    }
}
