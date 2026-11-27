<?php

namespace App\Ecommerce\Product\FormSegments\Forms;

class Form
{
    public $name;
    public $type;
    public $value;
    public $label;
    public $validation;
    public $dependsOn;
    public $hr;
    public $options;
    public $info;
    public $question;
    public $dbColumn;
    public $multiple;
    public $accept;
    public $selectTwo;
    public $formGroupClass;
    public function __construct()
    {
        
    }

    public function name($name) {
        $this->name = $name;
        return $this;
    }

    public function type($type) {
        $this->type = $type;
        return $this;
    }

    public function value($value) {
        if($this->type == 'number'){
            $this->value = getAmount($value);
        }else{
            $this->value = $value;
        }
        return $this;
    }

    public function label($label) {
        $this->label = $label;
        return $this;
    }

    public function validation($validation) {
        $this->validation = $validation;
        return $this;
    }

    public function dependsOn($dependsOn) {
        $this->dependsOn = $dependsOn;
        return $this;
    }

    public function hr($hr) {
        $this->hr = $hr;
        return $this;
    }

    public function info($info) {
        $this->info = $info;
        return $this;
    }

    public function question($question) {
        $this->question = $question;
        return $this;
    }

    public function options($options) {
        $this->options = $options;
        return $this;
    }

    public function dbColumn($dbColumn) {
        $this->dbColumn = $dbColumn;
        return $this;
    }

    public function multiple($multiple) {
        $this->multiple = $multiple;
        return $this;
    }

    public function accept($accept) {
        $this->accept = $accept;
        return $this;
    }

    public function selectTwo($selectTwo) {
        $this->selectTwo = $selectTwo;
        return $this;
    }

    public function formGroupClass($formGroupClass) {
        $this->formGroupClass = $formGroupClass;
        return $this;
    }
}
