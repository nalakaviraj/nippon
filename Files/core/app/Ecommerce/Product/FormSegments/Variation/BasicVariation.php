<?php

namespace App\Ecommerce\Product\FormSegments\Variation;

use App\Ecommerce\Product\FormSegments\General\FormGroup\DownloadableFileGroup;
use App\Ecommerce\Product\FormSegments\General\FormGroup\TaxGroup;

class BasicVariation extends Variation implements VariationFields
{
    public function fields()
    {
        return [];
    }
}
