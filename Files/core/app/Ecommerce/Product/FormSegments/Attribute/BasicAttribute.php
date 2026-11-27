<?php

namespace App\Ecommerce\Product\FormSegments\Attribute;

use App\Ecommerce\Product\FormSegments\Attribute\FormGroup\BasicForm;

class BasicAttribute extends Attribute implements AttributeFields
{
    public function fields()
    {
        return (new BasicForm())->fields();
    }
}
