<div class="checkout-product__wrapper">
    @foreach ($cartItems as $item)
        <div class="checkout-product__item">
            <div class="checkout-product__item__thumb">
                <img src="{{ $item['product_image'] }}" alt="img">
            </div>
            <div class="checkout-product__item__right">
                <div class="checkout-product__item__content">
                    <h6 class="title mb-1">
                        {{ __($item['product_name']) }}
                    </h6>
                    <p class="tag">
                        {{ __($item['product']->categories->first()?->name ?? 'Uncategorized') }}
                    </p>
                </div>
                <h6 class="price mb-0 text-end">
                    {{ showAmount($item['subtotal']) }}
                    @if ($item['product']->tax_status == 'taxable')
                        <small>@lang('including tax')</small>
                    @endif
                    @php $grandTotal += $item['subtotal']; @endphp
                </h6>
            </div>
        </div>
    @endforeach
</div>

<ul class="checkout-information__list">
    <li>
        <span>@lang('Subtotal')</span> <span>{{ showAmount($cartManager->getCartSummary()->subtotal) }}</span>
    </li>
    <li class="shipping-charge-container">
        <span>@lang('Delivery fee')</span> <span class="amount">0</span>
    </li>
    @if ($cartManager->getCartSummary()->discount > 0)
        <li>
            <span>@lang('Saved')</span> <span class="text--base">-
                {{ showAmount($cartManager->getCartSummary()->discount) }}</span>
        </li>
    @endif
</ul>
<div class="checkout-information__total total-container">
    <span>@lang('Total')</span> <span
        data-base="{{ getAmount($cartManager->getCartSummary()->subtotal - $cartManager->getCartSummary()->discount) }}"
        class="amount">{{ showAmount($cartManager->getCartSummary()->subtotal - $cartManager->getCartSummary()->discount) }}</span>
</div>
