<?php

namespace App\Ecommerce\Product\Store;

class BasicStore extends StoreManager {
    public function finalizeData($product){
        $this->formattedData['name'] = $this->formattedData['name'] ?? '';
        $this->formattedData['description'] = $this->formattedData['description'] ?? '';
        $this->formattedData['short_description'] = $this->formattedData['short_description'] ?? '';
        $this->formattedData['is_featured'] = $this->formattedData['is_featured'] ? \App\Constants\Status::YES : \App\Constants\Status::NO;
        $this->formattedData['show_deals'] = $this->formattedData['show_deals'] ? \App\Constants\Status::YES : \App\Constants\Status::NO;
        $this->formattedData['limited_stock'] = $this->formattedData['limited_stock'] ? \App\Constants\Status::YES : \App\Constants\Status::NO;
    }
}
