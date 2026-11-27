<?php

namespace App\Ecommerce\Product\FormSegments\Forms;

class Textarea extends Form
{
    public function render()
    {
        return view('admin.product.form.fields.textarea', [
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
