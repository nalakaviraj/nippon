<?php

namespace App\Ecommerce\Product;

use App\Ecommerce\Product\FormSegments\Basic\ProductBasic;
use App\Ecommerce\Product\FormSegments\Forms\CategorySelector;
use App\Ecommerce\Product\FormSegments\Forms\MediaContent;
use App\Ecommerce\Product\FormSegments\Forms\SpecificationContent;
use App\Ecommerce\Product\FormSegments\General\PriceTaxAndProduct;
use App\Ecommerce\Product\FormSegments\Inventory\OnlySku;
use App\Ecommerce\Product\FormSegments\LinkedProduct\OnlyUpsell;
use App\Ecommerce\Product\FormSegments\Vehicle\VehicleFields;

class ExternalProduct extends Product
{
    public $title = 'External Product';
    public $description = 'An external product that can be linked to an external product';
    public $globalConfig;

    public function __construct()
    {
        $this->key = 'external';
        $this->basicFields         = new ProductBasic();
        $this->vehicleFields       = new VehicleFields();
        $this->generalFields       = new PriceTaxAndProduct();
        $this->inventoryFields     = new OnlySku();
        $this->linkedProductFields = new OnlyUpsell();
        $this->categoryFields      = new CategorySelector();
        $this->mediaFields         = new MediaContent();
        $this->specificationFields = new SpecificationContent();


        $this->globalConfig = [
            'forms' => [
            ],
            'right_position' => true,
        ];
    }
}
