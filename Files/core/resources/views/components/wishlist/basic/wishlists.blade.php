@props(['wishlists' => [], 'cartProducts' => []])
<div class="wishListCard products-container">
    @if (!blank($wishlists))
        <div class="row gy-4">
            @foreach ($wishlists as $wishlist)
                @php
                    $product = $wishlist->product;
                    $discountLabel = null;

                    if ($product->isOnSale() && ($product->regular_price ?? 0) > 0 && ($product->sale_price ?? 0) > 0) {
                        $discountLabel =
                            '-' .
                            round((($product->regular_price - $product->sale_price) / $product->regular_price) * 100) .
                            '%';
                    } elseif ($product->isOnSale()) {
                        $discountLabel = __('Hot');
                    }

                    $inStock = true;
                    if ($product->isSimple() && $product->inventory_type == \App\Constants\Status::TRACK_INVENTORY) {
                        $inStock = $product->stock_quantity > 0;
                    }
                @endphp
                <div class="col-xxl-3 col-lg-4 col-md-6 wishlistItem">
                    <div class="product-card2">
                        <x-product.wishlist-button :product="$product" :only_remove="true" />
                        <div class="product-card2__header">
                            <div class="product-card2__thumb">
                                <img src="{{ getImageSrc('product', $product->main_image ?? '') }}"
                                    alt="{{ __($product->name) }}">
                            </div>
                        </div>

                        <div class="product-card2__body">
                            <span class="product-card2__cat">
                                {{ __($product->categories()->first()->name ?? '') }}
                            </span>

                            <ul class="rating-list">
                                @php echo displayRating($product->avg_rating_calc) @endphp
                                <li class="rating-list__item">
                                    <span class="rating-list__text">
                                        ({{ getAmount($product->total_review_calc ?? 0) }})
                                    </span>
                                </li>
                            </ul>

                            <h5 class="product-card2__title">
                                <a href="{{ route('product.details', $product->slug) }}" tabindex="0">
                                    {{ __($product->name) }}
                                </a>
                            </h5>

                            <h6 class="product-card2__price">
                                <span
                                    data-price="{{ $product->sale_price > 0 ? $product->sale_price : $product->regular_price }}">
                                    <span>
                                        {{ gs('cur_sym') }}{{ getAmount($product->sale_price > 0 ? $product->sale_price : $product->regular_price) }}
                                    </span>

                                    @if ($product->isOnSale() && ($product->regular_price ?? 0) > 0)
                                        <del>{{ gs('cur_sym') }}{{ getAmount($product->regular_price) }}</del>
                                    @endif
                                </span>
                                <input type="hidden" name="amount" tabindex="0">
                            </h6>
                        </div>

                        <div class="product-card2__footer">
                            <input type="hidden" class="quantityInput" name="quantity" value="1" tabindex="0">

                            @if ($product->isGrouped() || $product->isVariable())
                                <a href="{{ route('product.details', $product->slug) }}"
                                    class="w-100 btn btn--sm btn--base">
                                    @lang('View Details')
                                </a>
                            @else
                                <button type="button" class="addProductToCart w-100 btn btn--sm btn--base"
                                    data-slug="{{ $product->slug }}" tabindex="0">
                                    @lang('Add to Cart')
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <x-wishlist.basic.item.empty />
    @endif
</div>
