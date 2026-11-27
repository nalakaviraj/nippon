<div class="cart__sidebar">
    <div class="cart__header">
        <div>
            <h6 class="title mb-0">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path
                        d="M19.875 9.375H4.125C3.50368 9.375 3 9.87868 3 10.5C3 11.1213 3.50368 11.625 4.125 11.625H19.875C20.4963 11.625 21 11.1213 21 10.5C21 9.87868 20.4963 9.375 19.875 9.375Z"
                        fill="currentColor" />
                    <path
                        d="M7.96101 8.62501L9.78876 6.60488C9.94851 6.42638 10.0288 6.20513 10.0288 5.98388C10.0288 5.73188 9.92413 5.48288 9.72426 5.30138C9.34626 4.96013 8.76201 4.98788 8.42076 5.36588L5.47363 8.62501H7.96138H7.96101Z"
                        fill="currentColor" />
                    <path
                        d="M16.0386 8.62501H18.5263L15.5792 5.36588C15.2379 4.98788 14.6537 4.96013 14.2757 5.30138C14.0758 5.48288 13.9712 5.73188 13.9712 5.98388C13.9712 6.20513 14.0511 6.42676 14.2112 6.60488L16.0386 8.62501Z"
                        fill="currentColor" />
                    <path
                        d="M4.57422 12.375L6.12784 18.1147C6.34834 18.9304 7.09272 19.5 7.93759 19.5H16.0627C16.9076 19.5 17.652 18.9304 17.8725 18.1147L19.4261 12.375H4.57422ZM9.07347 18.18C9.04872 18.1849 9.02397 18.1875 8.99959 18.1875C8.82447 18.1875 8.66772 18.0641 8.63247 17.886L7.88247 14.136C7.84197 13.9327 7.97359 13.7355 8.17647 13.6946C8.37972 13.6541 8.57734 13.7858 8.61784 13.9886L9.36784 17.7386C9.40834 17.9419 9.27672 18.1391 9.07384 18.18H9.07347ZM12.375 17.8125C12.375 18.0195 12.207 18.1875 12 18.1875C11.793 18.1875 11.625 18.0195 11.625 17.8125V14.0625C11.625 13.8555 11.793 13.6875 12 13.6875C12.207 13.6875 12.375 13.8555 12.375 14.0625V17.8125ZM15.3675 17.886C15.3318 18.0641 15.1751 18.1875 15.0003 18.1875C14.976 18.1875 14.9512 18.1852 14.9265 18.18C14.7232 18.1395 14.5916 17.9419 14.6325 17.7386L15.3825 13.9886C15.423 13.7858 15.6195 13.6538 15.8238 13.6946C16.0271 13.7351 16.1587 13.9327 16.1178 14.136L15.3675 17.886Z"
                        fill="currentColor" />
                </svg>
                <span class="cartItemsCount">{{ getCartItemsCount() }}</span> @lang('items')
            </h6>
            <a href="{{ route('shopping_cart') }}" class="cart__page__link">@lang('Show in Cart Page')</a>
        </div>
        <div>
            <a class="sidebar-close-btn" href="javascript:void(0)"><i class="las la-times"></i></a>
        </div>
    </div>
    <div class="cart__body sidebarCartItems">
        @forelse (getCartItems() as $cartItem)
            @include('Template::partials.sidebar_cart_item', ['cartItem' => $cartItem])
        @empty
            <div class="empty-message">
                <div class="empty-message-icon">
                    <img src="{{ asset('assets/images/empty_cart.png') }}" alt="img">
                </div>
                <p class="empty-message-text">
                    @lang('No items found')
                </p>
                <a href="{{ route('products') }}" class="btn btn-outline--base btn--sm mt-3">@lang('View Products')</a>
            </div>
        @endforelse
    </div>
    <div class="cart-bottom">
        <div class="subtotal-price">
            <div class="cart__discount__area discountBox">
                <span class="discount-title">@lang('Discount')</span>
                <span class="discount-price discountAmount">0</span>
            </div>
            <div class="cart__total__area">
                <span class="subtotal-title">@lang('Total')</span>
                <span
                    class="subtotal-price payablePrice">{{ showAmount(getCartSummary()->subtotal - getCartSummary()->discount) }}</span>
            </div>
        </div>
        <a href="{{ route('checkout') }}" class="checkout-btn btn btn--base w-100">
            @lang('Checkout') <i class="las la-arrow-right"></i>
        </a>
    </div>
</div>

@push('script')
    <script>
        (function($) {
            "use strict";

            // Ensure showAmount exists globally.
            if (typeof window.showAmount !== 'function') {
                window.showAmount = function(amount) {
                    const num = Number(amount) || 0;
                    const formatted = num.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                    return "{{ gs('cur_sym') }}" + formatted;
                };
            }

            const showAmount = window.showAmount;

            const discountAmount = "{{ getCartSummary()->discount }}";
            showDiscount(discountAmount);

            PubSub.subscribe('addedToCart', function(msg, res) {
                if ($('.sidebarCartItems').find('.singleCartItemSidebar').length <= 0) {
                    $('.sidebarCartItems').html(``);
                }
                let cartItem = res.cart_item;
                updateSidebarTotal(res.cart_summary);
                showDiscount(res.cart_summary.discount);
                if ($(`.singleCartItemSidebar[data-id=${cartItem.id}]`).length > 0) {
                    $(`.singleCartItemSidebar[data-id=${cartItem.id}]`).remove();
                }
                $.get(`{{ route('cart.show.single') }}/${cartItem.product_id}/${cartItem.variation_id}`,
                    function(response) {
                        $('.sidebarCartItems').append(response);
                    });
            });

            PubSub.subscribe('cartCountChanged', function(msg, cartCount) {
                $('.cartItemsCount').text(cartCount);
            });

            PubSub.subscribe('removeFromCart', function(msg, response) {
                if (response.response.status == 'success') {
                    let removeBtn = $(`.removeCartItem[data-id=${response.itemId}]`);
                    let row = removeBtn.closest('.cart__item');
                    row.remove();
                    if ($('.sidebarCartItems').find('.singleCartItemSidebar').length <= 0) {
                        $('.sidebarCartItems').html(`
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
                    showDiscount(response.response.data.summary.discount);
                    updateSidebarTotal(response.response.data.summary);
                }
            });

            PubSub.subscribe('updateDiscount', function(msg, response) {
                showDiscount(response.discount);
                updateSidebarTotal(response);
            });

            function showDiscount(discountAmount) {
                if (discountAmount > 0) {
                    $('.discountBox').removeClass('d-none');
                    $('.discountBox').find('.discountAmount').text(showAmount(discountAmount));
                } else {
                    $('.discountBox').addClass('d-none');
                }
            }

            function parseAmount(value) {
                if (!value) return 0;
                const number = value.toString().replace(/[^0-9\.\-]/g, '');
                return parseFloat(number) || 0;
            }

            function refreshSidebarTotal() {
                let total = 0;
                $('.sidebarCartItemSubtotal').each(function() {
                    total += parseAmount($(this).text());
                });

                const discount = parseAmount($('.discountAmount').text());
                $('.payablePrice').text(showAmount(total - discount));
            }

            function updateSidebarTotal(summary) {
                // If server summary is provided, use it (more reliable) otherwise fall back to DOM totals.
                if (summary && typeof summary.subtotal !== 'undefined') {
                    const discount = summary.discount || 0;
                    const subtotal = summary.subtotal || 0;
                    $('.payablePrice').text(showAmount(subtotal - discount));
                } else {
                    refreshSidebarTotal();
                }
            }

            PubSub.subscribe('updateQty', function(msg, response) {
                let cartItemRow = $(`.singleCartItemSidebar[data-id=${response.itemId}]`);
                cartItemRow.find('.cartItemQty').val(response.quantity);
                cartItemRow.find('.sidebarCartItemSubtotal').text(response.subtotal);
                updateSidebarTotal(response.summary);
            });


            let prevValue = 0;
            $(document).on('focus', '.cartItemQty', function() {
                prevValue = Number($(this).val());
            });

            let changeTimer;

            $(document).on('change', '.cartItemQty', function() {
                const input = $(this);
                clearTimeout(changeTimer);
                changeTimer = setTimeout(() => {
                    const row = $(this).closest('.singleCartItemSidebar');
                    const itemId = row.data('id');
                    const quantity = input.val();
                    if (quantity <= 0) {
                        input.val(1);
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
                            notify(res.status, res.message);

                            if (res.status == 'success') {
                                // Ensure sidebar total updates immediately (even if PubSub doesn't fire)
                                if (res.data?.summary?.payable !== undefined) {
                                    $('.payablePrice').text(showAmount(res.data.summary
                                        .payable));
                                }

                                // Update the row subtotal immediately as well
                                const cartItemRow = $(
                                    `.singleCartItemSidebar[data-id=${itemId}]`);
                                cartItemRow.find('.sidebarCartItemSubtotal').text(res.data
                                    .item_subtotal);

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

        })(jQuery);
    </script>
@endpush
