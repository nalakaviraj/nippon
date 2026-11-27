<?php

namespace App\Ecommerce\Product\FormSegments\GlobalConfig;

class IsVirtual{
    public $label = 'Is Virtual';
    public $type = 'checkbox';
    public $name = 'is_virtual';
    public $view = 'admin.product.form.global_config.is_virtual';

    public function __construct($hasMultiple = false)
    {
        if($hasMultiple) $this->name = 'is_virtual[]';
    }
}
