<?php

namespace App\Ecommerce\Product\FormSegments\Forms;

class Input extends Form
{
    public function render()
    {
        return view('admin.product.form.fields.input', [
            'name'           => $this->name,
            'type'           => $this->type,
            'value'          => $this->value,
            'label'          => $this->label,
            'validation'     => $this->validation,
            'dependsOn'      => $this->dependsOn,
            'hr'             => $this->hr,
            'info'           => $this->info,
            'question'       => $this->question,
            'multiple'       => $this->multiple,
            'accept'         => $this->accept,
            'formGroupClass' => $this->formGroupClass,
        ]);
    }
}
