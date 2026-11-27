<?php

namespace App\Ecommerce\Product\Store;

abstract class StoreManager {

    public $fields;

    public $formattedData;

    public function getBasicData($request){
        $data = [];
        $fields = $this->fields;
        foreach ($fields as $field) {
            $forDb = strtolower(str_replace('[]','',$field->dbColumn ? $field->dbColumn : $field->name));
            $fieldName = str_replace('[]','',$field->name);
            $data[$forDb] = $request->{$fieldName};
        }
        return $data;
    }

    public function getData($request,$product){
        $this->formattedData = $this->getBasicData($request);
    }

    public function finalizeData($product){

    }
}
