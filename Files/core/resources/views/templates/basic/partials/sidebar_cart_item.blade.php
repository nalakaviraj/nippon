<div class="cart__item singleCartItemSidebar" data-id="{{ $cartItem['id'] }}">
    <button type="button" class="cart__item__remove removeCartItem" data-id="{{ $cartItem['id'] }}"><i
            class="las la-trash-alt"></i></button>
    <div class="cart__item__img">
        <a href="{{ route('product.details', $cartItem['product']->slug) }}"><img src="{{ $cartItem['product_image'] }}"
                alt="img"></a>
    </div>
    <div class="cart__item__content">
        <h6 class="cart__item__title"><a href="{{ route('product.details', $cartItem['product']->slug) }}"
                class="line-limitation-2">{{ __($cartItem['product']->name) }}</a>
        </h6>

        <div class="cart__item__rating-price">
            <div class="cart-item__rating">
                <p class="product-short-info">
                    @if ($cartItem['product']->tax_status == 'taxable')
                        @lang('Including tax')
                    @else
                        @lang('No tax applicable')
                    @endif
                </p>
            </div>
            <span class="cart__item__price sidebarCartItemSubtotal">{{ showAmount($cartItem['subtotal']) }}</span>
        </div>

        <div class="cart-item-bottom">
            <div class="cart-item-bottom__content">
                <p class="product-short-info">
                    {{ __($cartItem['product']?->categories()->active()->first()?->name ?? 'Uncategorized') }}</p>
            </div>
            <ul class="qnty-cart-list">
                <li class="qnty-cart-list__item">
                    <div class="product-qty">
                        <button type="button" class="product-qty__btn productQtyDecrement minusQty">
                            <i class="fas fa-minus"></i>
                        </button>
                        <input type="number" min="1" class="product-qty__value quantityInput cartItemQty"
                            value="{{ $cartItem['quantity'] }}">
                        <button type="button" class="product-qty__btn productQtyIncrement plusQty">
                            <i class="las la-plus"></i>
                        </button>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</div>
