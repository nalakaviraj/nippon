<?php

namespace App\Ecommerce\Product\Store;

class ShippingStore extends StoreManager {
    public function finalizeData($product){
        $this->formattedData['weight'] = $this->formattedData['weight'] ?? 0;
        $this->formattedData['length'] = $this->formattedData['length'] ?? 0;
        $this->formattedData['width'] = $this->formattedData['width'] ?? 0;
        $this->formattedData['height'] = $this->formattedData['height'] ?? 0;
    }
}