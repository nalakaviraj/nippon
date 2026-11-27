<p class="cart-list-item__price">
    @if($item['offer_discount'] > 0)
    <span class="regular">{{ showAmount($item['original_price']) }}</span>
    @endif
    <span class="discount">{{ showAmount($item['price']) }}</span>
</p>