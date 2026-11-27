<?php

namespace App\Ecommerce\Product\FormSegments\Forms;

class Toggle extends Form
{
    public function render()
    {
        return view('admin.product.form.fields.toggle', [
            'name'      => $this->name,
            'label'     => $this->label,
            'dependsOn' => $this->dependsOn,
            'info'      => $this->info,
            'value'     => $this->value,
        ]);
    }
}
