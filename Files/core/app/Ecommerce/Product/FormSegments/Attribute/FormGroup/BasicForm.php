<?php

namespace App\Ecommerce\Product\FormSegments\Attribute\FormGroup;

use App\Ecommerce\Product\FormSegments\Forms\Input;
use App\Ecommerce\Product\FormSegments\Forms\Select;
use App\Ecommerce\Product\FormSegments\Forms\Toggle;

class BasicForm
{
    public function fields()
    {
        return [
            (new Input())
                ->name('attribute_name[]')
                ->type('text')
                ->label('Name')
                ->validation(['required']),

            (new Select())
                ->name('attribute_control_type[]')
                ->type(null)
                ->label('Control type')
                ->validation(['required'])
                ->options([
                    'dropdown'   => 'Dropdown List',
                    'radio'      => 'Radio Button List',
                    'color'      => 'Color Square',
                    'image'      => 'Image Square',
                    'color_text' => 'Color & Text Box',
                    'image_text' => 'Image & Text Box',
                ]),

            (new Toggle())
                ->name('attribute_is_visible[]')
                ->type(null)
                ->label('Visible on the product page')
                ->validation(['nullable']),

            (new Toggle())
                ->name('attribute_save_globally[]')
                ->type(null)
                ->label('Save global')
                ->validation(['nullable']),
        ];
    }
}
