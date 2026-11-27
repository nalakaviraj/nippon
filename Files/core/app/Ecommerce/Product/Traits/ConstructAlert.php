<?php

namespace App\Ecommerce\Product\Traits;

trait ConstructAlert {
    public $alerts = [];

    public function __construct($alerts = [])
    {
        $this->alerts = $alerts;
    }
}
