<?php

namespace App\Ecommerce\Product\FormSegments\Inventory;

use App\Ecommerce\Product\FormSegments\Inventory\FormGroup\BasicField;

class BasicInventory extends Inventory implements InventoryFields
{
    public function fields()
    {
        return (new BasicField())->fields();
    }
}
