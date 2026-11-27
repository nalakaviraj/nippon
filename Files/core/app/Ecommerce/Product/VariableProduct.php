<?php

namespace App\Ecommerce\Product;

use App\Ecommerce\Product\FormSegments\Attribute\WithVariation;
use App\Ecommerce\Product\FormSegments\Basic\ProductBasic;
use App\Ecommerce\Product\FormSegments\Forms\CategorySelector;
use App\Ecommerce\Product\FormSegments\Forms\MediaContent;
use App\Ecommerce\Product\FormSegments\Forms\SpecificationContent;
use App\Ecommerce\Product\FormSegments\General\Tax;
use App\Ecommerce\Product\FormSegments\Variation\BasicVariation;
use App\Ecommerce\Product\FormSegments\Vehicle\VehicleFields;

class VariableProduct extends Product
{
    public $title       = 'Variable Product';
    public $description = 'A variable product that can have multiple variations';
    public $globalConfig;

    public function __construct()
    {
        $this->key           = 'variable';
        $this->basicFields   = new ProductBasic();
        $this->vehicleFields = new VehicleFields();
        $this->generalFields = new Tax();

        $this->attributeFields     = new WithVariation();
        $this->variationFields     = new BasicVariation();
        $this->categoryFields      = new CategorySelector();
        $this->mediaFields         = new MediaContent();
        $this->specificationFields = new SpecificationContent();

        $this->globalConfig = (object) [
            'forms'           => [],
            'header_position' => false,
            'right_position'  => true,
            'tab_position'    => true,
        ];
    }
}
