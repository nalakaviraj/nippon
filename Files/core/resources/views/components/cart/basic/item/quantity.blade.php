@php
    $product = $item['product'] ?? null;
    $variation = $item['variation'] ?? null;
    $minQty = 1;
    $maxQty = null;

    if ($variation) {
        $minQty = $variation->min_cart_quantity > 0 ? $variation->min_cart_quantity : 1;
        $maxQty = $variation->max_cart_quantity > 0 ? $variation->max_cart_quantity : null;

        $trackInventory = $variation->trackInventory();
        $allowBackorder = $variation->allow_backorder;
        $stockQty = $variation->stock_quantity;
    } else {
        $minQty = $product?->min_cart_quantity > 0 ? $product->min_cart_quantity : 1;
        $maxQty = $product?->max_cart_quantity > 0 ? $product->max_cart_quantity : null;

        $trackInventory = $product?->trackInventory();
        $allowBackorder = $product?->allow_backorder;
        $stockQty = $product?->stock_quantity;
    }

    if ($trackInventory && !$allowBackorder) {
        $maxQty = $maxQty ? min($maxQty, $stockQty) : $stockQty;
    }
@endphp

<ul class="qnty-cart-list">
    <li class="qnty-cart-list__item item-quantity">
        <div class="qtyInput product-qty">
            <button type="button" class="quantity-btn minus-btn qtyDecrease product-qty__btn productQtyDecrement minusQty">
                <i class="fa-solid fa-minus"></i>
            </button>
            <input type="number"
                class="quantity-spinner text-center product-qty__value quantityInput qtyValue"
                min="{{ $minQty }}"
                @if(!is_null($maxQty)) max="{{ $maxQty }}" @endif
                value="{{ $item['quantity'] ?? 1 }}" />
            <button type="button" class="quantity-btn plus-btn qtyIncrease product-qty__btn productQtyIncrement plusQty">
                <i class="fa-solid fa-plus"></i>
            </button>
        </div>
    </li>
</ul>
