@props(['product', 'only_remove' => false])

@php
    $only_remove = request()->routeIs('wishlist.index') ? true : $only_remove;
@endphp

<button @class([
    'wishlist-btn',
    'addToWishList',
    'active' => !$only_remove && inWishlist($product->id),
    'text--danger' => $only_remove,
    'onlyRemove' => $only_remove,
    'product-item__delete-btn action-button' => $only_remove,
]) type="button" data-id="{{ $product->id }}">
    @if ($only_remove)
        <i class="las la-trash-alt"></i>
    @else
        <i class="add lar la-heart"></i>
        <i class="remove las la-heart"></i>
    @endif
</button>

@pushOnce('script', 'wishlist-button-script')
    <script>
        'use strict';
        (function($) {
            $(document).on('click', '.addToWishList', function() {
                const button = $(this);
                const productId = $(this).attr('data-id');

                $.ajax({
                    url: "{{ route('wishlist.add', ':id') }}".replace(':id', productId),
                    method: 'POST',
                    data: {
                        '_token': "{{ csrf_token() }}"
                    },
                    success(res) {
                        notify(res.status, res.message);
                        if (res.remark == 'added') button.addClass('active');
                        else if (res.remark == 'removed') button.removeClass('active');

                        if ($(button).hasClass('onlyRemove')) {
                            $(button).closest('.wishlistItem').remove();
                            if (res.data.html) {
                                $('.wishListCard').html(res.data.html);
                            }
                        }

                        PubSub.publish('wishlistCountChanged', res.data.wishlist_count);
                    }
                })
            });
        })
        (jQuery);
    </script>
@endPushOnce
