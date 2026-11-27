<?php

namespace App\Ecommerce\Product\Store;

class CategoryStore extends StoreManager
{
    public function getData($request, $product)
    {
        $product->categories()->sync($request->category_id);
    }
}
