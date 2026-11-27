<?php

namespace App\Ecommerce\Product\Store;

class InventoryStore extends StoreManager
{
    public function finalizeData($product)
    {
        $this->formattedData['display_available']      = !empty($this->formattedData['display_available']) ? 1 : 0;
        $this->formattedData['display_stock_quantity'] = !empty($this->formattedData['display_stock_quantity']) ? 1 : 0;
        $this->formattedData['allow_backorder']        = $this->formattedData['allow_backorder'] ?? null;
        $this->formattedData['stock_quantity']         = $this->formattedData['stock_quantity'] ?? 0;
        $this->formattedData['stock_unit_id']          = $this->formattedData['stock_unit_id'] ?? 0;
        $this->formattedData['min_stock_quantity']     = $this->formattedData['min_stock_quantity'] ?? 0;
        $this->formattedData['low_stock_activity']     = $this->formattedData['low_stock_activity'] ?? 0;
        $this->formattedData['threshold_quantity']     = $this->formattedData['threshold_quantity'] ?? 0;
        $this->formattedData['min_cart_quantity']      = $this->formattedData['min_cart_quantity'] ?? 0;
        $this->formattedData['max_cart_quantity']      = $this->formattedData['max_cart_quantity'] ?? 0;
    }
}
