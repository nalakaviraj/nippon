<?php

namespace App\Ecommerce\Product;

use App\Ecommerce\Product\FormSegments\Attribute\BasicAttribute;
use App\Ecommerce\Product\FormSegments\Basic\ProductBasic;
use App\Ecommerce\Product\FormSegments\Forms\CategorySelector;
use App\Ecommerce\Product\FormSegments\Forms\MediaContent;
use App\Ecommerce\Product\FormSegments\Forms\SpecificationContent;
use App\Ecommerce\Product\FormSegments\General\SimpleGeneral;
use App\Ecommerce\Product\FormSegments\Inventory\BasicInventory;
use App\Ecommerce\Product\FormSegments\LinkedProduct\UpsellAndCrossSell;
use App\Ecommerce\Product\FormSegments\Vehicle\VehicleFields;

class SimpleProduct extends Product
{
    public $title       = 'Simple Product';
    public $description = 'A simple product that can be sold directly to customers';
    public $globalConfig;

    public function __construct()
    {
        $this->basicFields         = new ProductBasic();
        $this->vehicleFields       = new VehicleFields();
        $this->generalFields       = new SimpleGeneral();
        $this->inventoryFields     = new BasicInventory();
        $this->linkedProductFields = new UpsellAndCrossSell();
        $this->attributeFields     = new BasicAttribute();
        $this->categoryFields      = new CategorySelector();
        $this->mediaFields         = new MediaContent();
        $this->specificationFields = new SpecificationContent();
        $this->key                 = 'simple';

        $this->globalConfig = (object) [
            'forms'           => [],
            'header_position' => false,
            'right_position'  => true,
            'tab_position'    => false,
        ];
    }
}
