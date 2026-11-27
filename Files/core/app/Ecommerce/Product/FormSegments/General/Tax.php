<?php

namespace App\Ecommerce\Product\FormSegments\General;

use App\Ecommerce\Product\FormSegments\General\FormGroup\TaxGroup;

class Tax extends General implements GeneralFields
{
    public function fields()
    {
        return (new TaxGroup())->fields();
    }
}
