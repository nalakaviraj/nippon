<?php

namespace App\Ecommerce\Product\FormSegments\Attribute;

use App\Ecommerce\Product\FormSegments\Attribute\FormGroup\BasicForm;
use App\Ecommerce\Product\FormSegments\Forms\Toggle;

class WithVariation extends Attribute implements AttributeFields
{
    public function fields()
    {
        return array_merge((new BasicForm())->fields(), [
            (new Toggle())
                ->name('attribute_is_variation[]')
                ->type(null)
                ->label('Use for variations')
                ->validation(['nullable']),
        ]);
    }
}
