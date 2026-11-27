<?php

namespace App\Ecommerce\Product\FormSegments\Forms;

class Select extends Form
{

    public function render()
    {
        return view('admin.product.form.fields.select', [
            'name'       => $this->name,
            'label'      => $this->label,
            'validation' => $this->validation,
            'options'    => $this->options,
            'dependsOn'  => $this->dependsOn,
            'hr'         => $this->hr,
            'info'       => $this->info,
            'multiple'   => $this->multiple,
            'selectTwo'  => $this->selectTwo,
            'value'      => $this->value,
        ]);
    }
}
