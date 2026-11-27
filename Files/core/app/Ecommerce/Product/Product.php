<?php

namespace App\Ecommerce\Product;

use App\Ecommerce\Product\FormSegments\Attribute\AttributeFields;
use App\Ecommerce\Product\FormSegments\Basic\BasicFields;
use App\Ecommerce\Product\FormSegments\General\GeneralFields;
use App\Ecommerce\Product\FormSegments\Inventory\InventoryFields;
use App\Ecommerce\Product\FormSegments\LinkedProduct\LinkedProductFields;
use App\Ecommerce\Product\FormSegments\Shipping\ShippingFields;
use App\Ecommerce\Product\FormSegments\Variation\VariationFields;

abstract class Product
{
    public string $key;
    public BasicFields $basicFields;
    public GeneralFields $generalFields;
    public InventoryFields $inventoryFields;
    public ShippingFields $shippingFields;
    public $vehicleFields;
    public LinkedProductFields $linkedProductFields;
    public AttributeFields $attributeFields;
    public VariationFields $variationFields;
    public $categoryFields;
    public $mediaFields;
    public $specificationFields;

    public static $details;

    public function getSegments()
    {
        return array_filter([
            $this->basicFields ?? null,
            $this->vehicleFields ?? null,
            $this->generalFields ?? null,
            $this->inventoryFields ?? null,
            $this->shippingFields ?? null,
            $this->linkedProductFields ?? null,
            $this->attributeFields ?? null,
            $this->variationFields ?? null,
            $this->categoryFields ?? null,
            $this->mediaFields ?? null,
            $this->specificationFields ?? null,
        ]);
    }

    public function getStoreValidationRules()
    {
        $validationRules = [];

        foreach ($this->getSegments() as $segment) {
            foreach ($segment->fields() as $field) {
                $baseName = str_replace('[]', '', $field->name);

                $validationRules[$baseName] = $field->validation;

                // Optional: add per-item rule if needed
                if (str_ends_with($field->name, '[]')) {
                    $validationRules["{$baseName}.*"] = ['nullable'];
                }
            }
        }

        return $validationRules;
    }

    public function typeIcon()
    {
        return view('admin.product.icons.' . $this->key);
    }
}
