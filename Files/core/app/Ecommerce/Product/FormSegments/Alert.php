<?php

namespace App\Ecommerce\Product\FormSegments;

class Alert
{
    public $type;
    public $message;

    public function __construct($type, $message)
    {
        $this->type = $type;
        $this->message = $message;
    }

    public function render()
    {
        return "<div class='alert alert-$this->type p-3 align-items-center' role='alert'><i class='las la-info-circle me-2'></i> $this->message</div>";
    }
}
