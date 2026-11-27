@php
    $groupedProducts = $product->groupedProducts()->with('groupedProduct')->whereHas('groupedProduct',function($groupedProduct){
        $groupedProduct->active();
    })->get();
    $showCart = false;
@endphp
<div class="group-product-item__wrapper">
    @foreach ($groupedProducts as $groupProduct)
    @php
        $groupProduct = $groupProduct->groupedProduct;
    @endphp
        <div class="group-product-item">
            <div class="group-product-item__col">
                <h6 class="product-title mb-0">
                    <a href="{{ route('product.details', $groupProduct->slug) }}">{{ __($groupProduct->name) }}</a>
                </h6>
            </div>
        <div class="group-product-item__col">
            <div class="grouped-price-area">
                @if ($groupProduct->isVariable())
                    @php
                        $priceCollection = collect($groupProduct->variations->pluck('price'))
                            ->filter(fn($price) => $price > 0)
                            ->sort();
                        $hasMultiPrice = $priceCollection->unique()->count();
                        $startingPrice = $priceCollection->first();
                    @endphp

                    <span class="product-card__price--current">
                        @if ($hasMultiPrice > 1)
                            @lang('Starting at')
                        @else
                            @lang('Price')
                        @endif : {{ showAmount($startingPrice) }}
                    </span>
                @else
                    @if ($groupProduct->isOnSale())
                        <del>{{ showAmount($groupProduct->regular_price) }}</del>
                    @endif
                    <br>
                    <span>{{ showAmount($groupProduct->price) }}</span>
                @endif

                <div class="grouped-tax-area">
                    @if ($groupProduct->show_tax && $groupProduct->tax_status == 'taxable')
                        {{ __($groupProduct->tax->name) }} : {{ showAmount($groupProduct->tax->rate, currencyFormat: false) }}%
                    @endif
                </div>
            </div>
            </div>
            <div class="group-product-item__col">
                @if($groupProduct->isSimple() || $groupProduct->isExternal())
                    @php
                        $hasVisibleAttributes = $groupProduct->attributes()->withCount(['productAttributes'=>function($q) use ($groupProduct){
                                $q->where('product_id',$groupProduct->id)->where('is_visible',1);
                            }])->get()->sum('product_attributes_count');
                    @endphp
                    @if(blank($groupProduct->attributes) || !$hasVisibleAttributes)
                        <ul class="qnty-cart-list grouped-product-qty groupedQtyInput">
                            @php
                                if (!$showCart) {
                                    $showCart = true;
                                }
                                $disabled = false;
                                if ($groupProduct->isSimple()) {
                                    $disabled = $groupProduct && ($groupProduct->stock_quantity <= $groupProduct->min_stock_quantity) && ($groupProduct->low_stock_activity == \App\Constants\Status::LOW_STOCK_DISABLE_BUY_BUTTON);
                                }
                            @endphp

                            <li class="qnty-cart-list__item">
                                <div class="qtyInput product-qty">
                                    <button type="button" class="groupedQtyDecrease product-qty__btn">
                                        <i class="fas fa-minus"></i>
                                    </button>

                                    <input type="number" name="quantity[{{$groupProduct->id}}]" value="1" min="1" max="" class="groupedQtyValue product-qty__value" @if ($disabled) disabled @endif>

                                    <button type="button" class="groupedQtyIncrease product-qty__btn" @if ($disabled) disabled @endif>
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </li>
                        </ul>
                    @else
                        <a class="btn btn--dark btn-sm" href="{{ route('product.details', $groupProduct->slug) }}">@lang('Select Attribute')</a>
                    @endif
                @endif
                @if($groupProduct->isVariable())
                    <a class="btn btn--dark btn-sm" href="{{ route('product.details', $groupProduct->slug) }}">@lang('Select Variation')</a>
                @endif
            </div>
        </div>
    @endforeach
   </div>
    @if($showCart)
    <div class="my-3">
        <button type="submit" class="btn btn--base">@lang('Add to Cart')</button>
    </div>
    @endif



@pushOnce('script')
    <script>
        'use strict';

        (function($) {
            $(document).ready(function () {
                $('.groupedQtyInput').each(function () {
                    const $wrapper  = $(this);
                    const $input    = $wrapper.find('.groupedQtyValue');
                    const $btnMinus = $wrapper.find('.groupedQtyDecrease');
                    const $btnPlus  = $wrapper.find('.groupedQtyIncrease');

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
