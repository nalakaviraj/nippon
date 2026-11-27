<?php

namespace App\Ecommerce\Product\FormSegments\GlobalConfig;

class Downloadable{
    public $label = 'Is Downloadable';
    public $type = 'checkbox';
    public $name = 'is_downloadable';
    public $view = 'admin.product.form.global_config.downloadable';

    public function __construct($hasMultiple = false)
    {
        if($hasMultiple) $this->name = 'is_downloadable[]';
    }
}
