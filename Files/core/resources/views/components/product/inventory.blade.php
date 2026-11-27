@php
    $showInventory = false;
    $stockMessage = '';
    $lowStock = null;
    if ($product->isSimple()) {
        if ($product->inventory_type == Status::TRACK_INVENTORY && $product->display_available) {
            $showInventory = true;
            $stockText = '';
            if ($product->display_stock_quantity == Status::YES) {
                $label = __('Quantity');
                $stockText = $product->stock_quantity . ' ' . __($product->stockUnit?->name);
            } else {
                $label = __('Availability');
                $stockText = $product->stock_quantity > 0 ? __('In Stock') : __('Out of Stock');
            }

            $stockMessage =
                '<span class="label">' . $label . '</span>' . '<span class="value">' . $stockText . '</span>';
        }
    }
    if ($product->isVariable()) {
        if (isset($selectedVariation) && $selectedVariation) {
            if (
                $selectedVariation->inventory_type == Status::TRACK_INVENTORY &&
                $selectedVariation->display_available
            ) {
                $showInventory = true;
                if ($selectedVariation->display_stock_quantity == Status::YES) {
                    $label = __('Quantity');
                    $stockText = $selectedVariation->stock_quantity . ' ' . __($selectedVariation->stockUnit?->name);
                } else {
                    $label = __('Availability');
                    $stockText = $selectedVariation->stock_quantity > 0 ? __('In Stock') : __('Out of Stock');
                }
                $stockMessage =
                    '<span class="label">' . $label . '</span>' . '<span class="value">' . $stockText . '</span>';
            }
        }
    }
@endphp

@if ($showInventory)
    @php
        $isOut = isset($stockText) && str_contains($stockText, __('Out'));
        $itemClass = $isOut ? 'product-stock red showStockQty' : 'product-stock showStockQty';
        $iconHtml = $label == __('Availability') ? '<i class="icon-39"></i>' : '';
    @endphp
    <li class="product-details-info__item {{ $itemClass }}">
        <span class="label">{{ $label }}</span>
        <span class="value">{{ $stockText }}</span>
    </li>
@endif
