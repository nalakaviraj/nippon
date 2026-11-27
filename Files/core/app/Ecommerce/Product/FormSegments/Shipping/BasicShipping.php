<?php

namespace App\Ecommerce\Product\FormSegments\Shipping;

use App\Ecommerce\Product\FormSegments\Shipping\FormGroup\BasicForm;

class BasicShipping extends Shipping implements ShippingFields
{
    public function fields()
    {
        return (new BasicForm())->fields();
    }
}
