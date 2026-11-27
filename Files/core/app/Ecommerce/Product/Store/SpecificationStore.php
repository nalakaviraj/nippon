<?php

namespace App\Ecommerce\Product\Store;

use App\Models\ProductMedia;

class SpecificationStore extends StoreManager
{
    public function getData($request, $product)
    {
        $keys = array_values(array_filter($request->spec_key ?? []));
        $values = array_values(array_filter($request->spec_value ?? []));
        $specifications = [
            'key' => $keys,
            'value' => $values
        ];

        $product->specifications = $specifications;
        $product->save();
    }
}
