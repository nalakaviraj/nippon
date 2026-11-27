<?php

namespace App\Ecommerce\Product\FormSegments\General\FormGroup;

use App\Ecommerce\Product\FormSegments\Forms\Input;

class DownloadableFileGroup
{
    public function fields()
    {
        return [
            (new Input())
                ->name('downloadable_file[]')
                ->type('file')
                ->label('Downloadable File')
                ->validation(['required'])
                ->multiple(true)
                ->accept('.png, .jpg')
                ->formGroupClass('d-none')
                ->info('You can choose multiple files. Supported files are: png, jpg'),
        ];
    }
}
