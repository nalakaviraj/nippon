<?php

namespace App\Ecommerce\Product\Store;

use App\Models\Product;
use Illuminate\Support\Facades\Validator;

class StoreProduct
{

    public $type;

    public $errors = null;

    public $product;

    public function store($id = null)
    {
        $request = request();
        $productType = $this->type;

        $validation  = Validator::make($request->all(), $productType->getStoreValidationRules());

        if ($validation->fails()) {
            $this->errors = $validation->errors();
            return $this;
        }

        $segments = $productType->getSegments();
        $product  = Product::find($id);

        if (!$product) {
            $product               = new Product();
            $product->product_type = $productType->key;
            $product->save();
        }

        $this->product = $product;
        $productData   = [];

        foreach ($segments as $segment) {
            if (!request()->is_virtual || $segment->title != 'Shipping') {
                $productStoreManager         = $segment->productStoreManager;
                $productStoreManager         = new $productStoreManager();
                $productStoreManager->fields = $segment->fields();
                $productStoreManager->getData($request, $product);
                $productStoreManager->finalizeData($product);
                $productData = array_merge($productData, $productStoreManager->formattedData ?? []);
            }
        }
        $this->product->update($productData);
        return $this;
    }
}
