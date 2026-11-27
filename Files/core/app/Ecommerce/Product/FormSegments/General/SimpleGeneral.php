<?php

namespace App\Ecommerce\Product\FormSegments\General;

use App\Ecommerce\Product\FormSegments\General\FormGroup\PriceGroup;
use App\Ecommerce\Product\FormSegments\General\FormGroup\TaxGroup;

class SimpleGeneral extends General implements GeneralFields
{
   public function fields()
   {
      return array_merge(
         (new PriceGroup())->fields(),
         (new TaxGroup())->fields(),
      );
   }
}
