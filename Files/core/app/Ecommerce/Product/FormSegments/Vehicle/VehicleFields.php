<?php

namespace App\Ecommerce\Product\FormSegments\Vehicle;

use App\Ecommerce\Product\FormSegments\Forms\Input;
use App\Ecommerce\Product\FormSegments\Forms\Select;
use App\Ecommerce\Product\Product;
use App\Ecommerce\Product\Store\VehicleStore;
use App\Ecommerce\Product\Traits\SegmentMeta;

class VehicleFields
{
    use SegmentMeta;

    public $title = 'Vehicle';
    public $view = 'admin.product.form.vehicle';
    public $productStoreManager = VehicleStore::class;

    public function fields()
    {
        $productDetails = Product::$details;
        return [
            (new Input())
                ->name('vehicle_year')
                ->label('Select Year')
                ->type('number')
                ->validation(['nullable'])
                ->value($productDetails?->vehicle_year),

            (new Input())
                ->name('vehicle_model')
                ->label('Car Model')
                ->type('text')
                ->validation(['nullable'])
                ->value($productDetails?->vehicle_model),

            (new Input())
                ->name('vehicle_engine')
                ->label('Select Engine')
                ->type('text')
                ->validation(['nullable'])
                ->value($productDetails?->vehicle_engine),

            (new Input())
                ->name('vehicle_engine_type')
                ->label('Engine Type')
                ->type('text')
                ->validation(['nullable'])
                ->value($productDetails?->vehicle_engine_type),
        ];
    }
}
