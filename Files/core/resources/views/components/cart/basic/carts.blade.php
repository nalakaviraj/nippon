@php
    $cartItems = $cartManager->getItems();
    $cartSummary = $cartManager->getCartSummary();
@endphp


<div class="cart-wrapper">
    <div class="cart-wrapper__left">
      
        <div class="cart-body">
            <ul class="cart-list cartItemsList">
                @forelse($cartItems as $item)
                    <x-cart.basic.item.single-item :item=$item />
                @empty
                    <x-cart.basic.item.no-item />
                @endforelse
            </ul>
        </div>
    </div>
    <div class="cart-wrapper__right ">
        <div class="checkout-information">
            <h5 class="title mb-3">@lang('Summary')</h5>
            <div class="cartSummarySection">
                <x-cart.basic.summary :cartSummary=$cartSummary />
            </div>
        </div>
    </div>
</div>

@push('script')
    <script>
        "use strict";
        let prevValue = 0;
        $(document).on('click', '.plusQty', function() {
            const input = $(this).siblings('.quantityInput');
            prevValue = Number(input.val());
        });

        $(document).on('click', '.minusQty', function() {
            const input = $(this).siblings('.quantityInput');
            prevValue = Number(input.val());
        });

        $(document).on('focus', '.quantityInput', function() {
            prevValue = Number($(this).val());
        });

        let changeTimer;

        $(document).on('change', '.quantityInput', function() {
            const input = $(this);
            clearTimeout(changeTimer);

            changeTimer = setTimeout(() => {
                const row = $(this).closest('.singleCartItem');
                const itemId = row.data('id');
                const min = Number(input.attr('min')) || 1;
                const max = Number(input.attr('max'));
                let quantity = Number(input.val());

                if (!quantity || quantity < min) {
                    input.val(min);
                    return;
                }

                if (max && quantity > max) {
                    quantity = max;
                    input.val(max);
                }

                if (quantity === prevValue) {
                    return;
                }

                $.ajax({
                    url: "{{ route('product.update_cart') }}",
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: itemId,
                        quantity: quantity
                    },
                    success: function(res) {
                        if (res.status == 'error') {
                            input.val(prevValue);
                        }
                        if (res.status == 'success') {
                            PubSub.publish('updateQty', {
                                itemId: itemId,
                                subtotal: res.data.item_subtotal,
                                quantity: quantity,
                                summary: res.data.summary,
                                summary_html: res.data.summary_html
                            });
                        }
                    }
                });
            }, 100);
        });



        PubSub.subscribe('updateQty', function(msg, response) {
            let row = $(`.singleCartItem[data-id=${response.itemId}]`);
            row.find('.quantityInput').val(response.quantity);
            row.find('.itemSubtotal').text(response.subtotal);
            $('.cartSummarySection').html(response.summary_html);
        });


        PubSub.subscribe('removeFromCart', function(msg, response) {

            if (response.response.status == 'success') {
                let removeBtn = $(`.removeCartItem[data-id=${response.itemId}]`);
                let row = removeBtn.closest('.singleCartItem');
                row.remove();
                if ($('.cartItemsList').find('.singleCartItem').length <= 0) {
                    $('.cartItemsList').html(`
                        <div class="empty-message">
                            <div class="empty-message-icon">
                                <img src="{{ asset('assets/images/empty_cart.png') }}" alt="img">
                            </div>
                            <p class="empty-message-text">
                                @lang('No items found')
                            </p>
                            <a href="{{ route('products') }}" class="btn btn-outline--base btn--sm mt-3">@lang('View Products')</a>
                        </div>
                    `);
                }

                $('.cartSummarySection').html(response.response.data.summary_html);
            }
        });
    </script>
@endpush
