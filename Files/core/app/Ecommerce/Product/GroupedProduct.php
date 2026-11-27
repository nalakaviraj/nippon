<?php

namespace App\Ecommerce\Product;

use App\Ecommerce\Product\FormSegments\Basic\ProductBasic;
use App\Ecommerce\Product\FormSegments\Forms\CategorySelector;
use App\Ecommerce\Product\FormSegments\Forms\MediaContent;
use App\Ecommerce\Product\FormSegments\Forms\SpecificationContent;
use App\Ecommerce\Product\FormSegments\Inventory\OnlySku;
use App\Ecommerce\Product\FormSegments\LinkedProduct\GroupedAndUpsell;
use App\Ecommerce\Product\FormSegments\Vehicle\VehicleFields;

class GroupedProduct extends Product
{
    public $title = 'Grouped Product';
    public $description = 'A grouped product that can contain other products';
    public $globalConfig;

    public function __construct()
    {
        $this->key = 'grouped';
        $this->basicFields         = new ProductBasic(true);
        $this->vehicleFields       = new VehicleFields();
        $this->inventoryFields     = new OnlySku();
        $this->linkedProductFields = new GroupedAndUpsell();
        $this->categoryFields      = new CategorySelector();
        $this->mediaFields         = new MediaContent();
        $this->specificationFields = new SpecificationContent();


        $this->globalConfig = [
            'forms' => [],
            'right_position' => true,
        ];
    }
}
