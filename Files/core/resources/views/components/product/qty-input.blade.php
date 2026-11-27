@props([
    'name'    => 'quantity',
    'min'     => 1,
    'max'     => null,
    'value'   => 1,
    'product' => null,
    'selectedVariation'=>null,
    'disabled' => false
])

<ul class="product-details-meta">
    <li class="product-details-meta__item">
        <div class="product-details__qty">
            <div class="qty-container qtyInput">
                <button class="qty-btn-minus qtyDecrease detailsQtyBtnMinus" type="button">
                    <i class="fa fa-minus"></i>
                </button>
                <input type="number" name="{{ $name }}" value="{{ $value }}" min="{{ $min }}" max="{{ $max }}"
                    class="input-qty qtyValue"  @if($disabled) readonly @endif>
                <button class="qty-btn-plus qtyIncrease" type="button">
                    <i class="fa fa-plus"></i>
                </button>
            </div>
        </div>
    </li>

    <li class="product-details-meta__item">
        <x-product.wishlist-button :product="$product" />
    </li>
    <li class="product-details-meta__item">
        <button type="button" class="wishlist-btn openShareModal" data-modal="#productShareModal">
            <i class="las la-share"></i>
        </button>
    </li>
    <li class="product-details-meta__item">
        <button type="submit" class="btn btn--base qtyAddCartBtn">
            @lang('Add To Cart')
        </button>
    </li>
</ul>


@pushOnce('script')
    <script>
        'use strict';

        (function($) {
            $(document).ready(function () {
                $('.qtyInput').each(function () {
                    const $wrapper  = $(this);
                    const $input    = $wrapper.find('.qtyValue');
                    const $btnMinus = $wrapper.find('.qtyDecrease');
                    const $btnPlus  = $wrapper.find('.qtyIncrease');

                    $btnMinus.on('click', function () {
                        const min = parseInt($input.attr('min')) || 1;
                        let   val = parseInt($input.val()) || min;
                        if (val > min) $input.val(val - 1);
                    });

                    $btnPlus.on('click', function () {

                        const max = parseInt($input.attr('max')) || 99;
                        let val = parseInt($input.val()) || 1;
                        if (val < max) $input.val(val + 1);
                    });
                });
            });
        })(jQuery);
    </script>
@endPushOnce

@pushOnce('script', 'share-modal-open')
    <script>
        'use strict';
        (function($) {
            $(document).on('click', '.openShareModal', function() {
                const target = $(this).data('modal');
                const modalEl = target ? document.querySelector(target) : null;
                if (!modalEl || typeof bootstrap === 'undefined') return;
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                modal.show();
            });
        })(jQuery);
    </script>
@endPushOnce
