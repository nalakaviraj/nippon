<li class="cart-list-item singleCartItem" data-id="{{ $item['id'] }}">
    <x-cart.basic.item.img :item=$item />
    <div class="cart-list-item__content">
        <div class="cart-list-item__content-top">
            <x-cart.basic.item.title :item=$item />
            <x-cart.basic.item.price :item=$item />
        </div>
        <div class="cart-list-item__content-middle">
            <div class="cart-list-item__variation">
                <x-cart.basic.item.variation :item=$item />
            </div>
            <div class="cart-list-item__content-info">
                <ul class="list">
                    <x-cart.basic.item.tax :item=$item />
                    <x-cart.basic.item.subtotal :item=$item />
                </ul>
            </div>
        </div>
        <div class="cart-list-item__content-bottom">
            <x-cart.basic.item.quantity :item=$item />
            <div class="cart-list-item__action">
                <x-cart.basic.item.remove :item=$item />
                <x-product.wishlist-button :product="$item['product']" />
            </div>
        </div>
    </div>
</li>
