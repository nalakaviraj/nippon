<?php

namespace App\Ecommerce\Product\FormSegments\Variation\VariationSegment;

use App\Ecommerce\Product\FormSegments\Forms\Hidden;
use App\Ecommerce\Product\FormSegments\Forms\Input;
use App\Ecommerce\Product\FormSegments\Forms\Toggle;
use App\Ecommerce\Product\FormSegments\General\FormGroup\DownloadableFileGroup;
use App\Ecommerce\Product\Product;

class GeneralSegment
{
    public $title = 'General';
    public $view = 'admin.product.form.variation.general';

    public function segmentFields($attribute_values = null)
    {
        $productDetails = Product::$details;

        if ($productDetails) {
            $theVariant = $productDetails->variations->where('attribute_values', $attribute_values)->first();
        }

        $arr = [
            (new Input())
                ->name('regular_price[]')
                ->type('number')
                ->label('Regular Price')
                ->validation(['nullable', 'numeric', 'min:0'])
                ->value(value: $theVariant?->regular_price ?? 0),

            (new Input())
                ->name('sale_price[]')
                ->type('number')
                ->label('Sales Price')
                ->validation(['nullable', 'numeric', 'min:0', 'lt:regular_price'])
                ->value($theVariant?->sale_price ?? 0),

            (new Toggle())
                ->name('schedule[]')
                ->type(null)
                ->label('Schedule')
                ->validation(['nullable'])
                ->value($theVariant?->sale_is_scheduled ?? 0)
                ->info('Does the sell price have a duration?'),

            (new Input())
                ->name('start_time[]')
                ->type('datetime-local')
                ->label('Start Time')
                ->validation(['required_if:schedule[],on', 'nullable', 'after_or_equal:today'])
                ->dependsOn('schedule[]|change')
                ->info('Sell price start time')
                ->value($theVariant?->schedule_sale_start ?? null),

            (new Input())
                ->name('end_time[]')
                ->type('datetime-local')
                ->label('End Time')
                ->validation(['required_if:schedule[],on', 'nullable', 'after:start_time'])
                ->dependsOn('schedule[]|change')
                ->info('Sell price end time')
                ->value($theVariant?->schedule_sale_end ?? null),
        ];

        return array_merge(
            $arr,
            (new DownloadableFileGroup())->fields(),
        );
    }
}
