@props([
    'product' => null,
    'offer' => null,
    'showcase' => 'general',
    'showBorder' => true,
])
@php
    $currentOffer = $offer;
@endphp
@if ($showcase == 'featured')
    <div class="feature-card">
        <img class="feature-card__thumb"
            src="{{ getImage(getFilePath('offerBanner') . '/' . $currentOffer->image ?? '') }}" alt="@lang('image')">
        <div class="feature-card__content">
            <h3 class="feature-card__title">
                <a href="{{ route('offers', $currentOffer->id) }}">
                    {{ __($currentOffer->name ?? '') }}
                </a>
            </h3>
            <p class="feature-card__desc">
                {{ __($currentOffer?->description ?? '') }}
            </p>
            <a class="btn btn--sm btn--base" href="{{ route('offers', $currentOffer->id) }}">
                @lang('Show Now')
            </a>
        </div>
    </div>
@elseif($showcase == 'special_offer_product')
    <div class="col-lg-4">
        <div class="product-card4">
            <div class="product-card4__header">
                <div class="product-card4__thumb">
                    <img src="{{ getImageSrc('product', $product->main_image ?? '') }}" alt="@lang('Product Image')">
                </div>
            </div>
            <div class="product-card4__body">
                <span class="product-card4__cat">
                    {{ __($product->categories()->first()->name ?? '') }}
                </span>
                <ul class="rating-list">
                    @php echo displayRating($product->avg_rating_calc) @endphp
                    <li class="rating-list__item">
                        <span class="rating-list__text">
                            ({{ getAmount($product->avg_rating_calc) }})
                        </span>
                    </li>
                </ul>
                <h5 class="product-card4__title">
                    <a href="{{ route('product.details', $product->slug) }}" tabindex="0">
                        {{ __($product->name) }}
                    </a>
                </h5>
                <h6 class="product-card4__price">
                    <span data-price="300.00000000">
                        <x-product.price :product="$product" :variations="$product->variations" />
                    </span>
                </h6>
            </div>
            <div class="product-card4__footer">
                <x-product.card.cart-btn class="w-100 btn btn--sm btn--base" :product="$product" />
            </div>
        </div>
    </div>
@elseif($showcase == 'deal')
    @php
        $discountLabel = null;
        if ($product->isOnSale() && ($product->regular_price ?? 0) > 0 && ($product->sale_price ?? 0) > 0) {
            $discountLabel =
                round((($product->regular_price - $product->sale_price) / $product->regular_price) * 100) . '%';
        } elseif ($product->isOnSale()) {
            $discountLabel = __('Hot');
        }
        $avgRating = getAmount($product->avg_rating_calc);
        $wishActive = inWishlist($product->id);
    @endphp
    <div class="product-card3">
        <div class="product-card3__thumb">
            <img src="{{ getImageSrc('product', $product->main_image ?? '') }}" alt="productImage">
        </div>
        <div class="product-card3__content">
            <div class="product-card3__content-body">
                <div class="product-card3__action">
                    <x-product.ratings :product="$product" />
                    @if ($discountLabel)
                        <span class="product-card3__discount">
                            {{ $discountLabel . __('Off') }}
                        </span>
                    @endif
                </div>
                <h5 class="product-card3__title">
                    <a href="{{ route('product.details', $product->slug) }}">
                        {{ __($product->name) }}
                    </a>
                </h5>
                <h6 class="product-card3__price">
                    <x-product.price :product="$product" :variations="$product->variations" />
                </h6>
            </div>
            <div class="product-card3__content-footer">
                <x-product.card.cart-btn class="w-100 btn btn--sm btn--base" :product="$product" />

            </div>
        </div>
    </div>
@elseif($showcase == 'collection')
    <div class="shop-block-one">
        <div class="inner-box">
            <div class="image-box">
                <ul class="option-list clearfix">
                    <li>
                        <x-product.wishlist-button :product="$product" />
                    </li>
                </ul>
                <figure class="image">
                    <img src="{{ getImageSrc('product', $product->main_image ?? '') }}" alt="@lang('image')">
                </figure>
            </div>
            <div class="lower-content">
                <div class="lower-content__body">
                    <span class="text">{{ __($product->categories()->first()->name ?? '') }}</span>
                    <ul class="rating-list">
                        @php echo displayRating($product->avg_rating_calc) @endphp
                        <li class="rating-list__item">
                            <span class="rating-list__text">
                                ({{ getAmount($product->avg_rating_calc) }})
                            </span>
                        </li>
                    </ul>
                    <h4><a href="{{ route('product.details', $product->slug) }}">{{ __($product->name) }}</a></h4>
                    <div class="price">
                        <x-product.price :product="$product" :variations="$product->variations" />
                    </div>
                </div>
                <div class="lower-content__footer">
                    <x-product.card.cart-btn class="w-100 btn btn--sm btn--base" :product="$product" />
                </div>
            </div>
        </div>
    </div>
@elseif($showcase == 'popular')
    @php
        $inStock = true;
        if ($product->isSimple() && $product->inventory_type == \App\Constants\Status::TRACK_INVENTORY) {
            $inStock = $product->stock_quantity > 0;
        }
    @endphp

    <div class="product-card2">
        <div class="product-card2__header">
            <div class="product-card2__thumb">
                <img src="{{ getImageSrc('product', $product->main_image ?? '') }}" alt="@lang('Product Image')">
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
                        ({{ getAmount($product->avg_rating_calc) }})
                    </span>
                </li>
            </ul>
            <h5 class="product-card2__title">
                <a href="{{ route('product.details', $product->slug) }}">
                    {{ __($product?->name ?? '') }}
                </a>
            </h5>
            <h6 class="product-card2__price">
                <x-product.price :product="$product" :variations="$product->variations" />
            </h6>
        </div>
        <div class="product-card2__footer">
            <x-product.card.cart-btn class="w-100 btn btn--sm btn--base" :product="$product" />
        </div>
    </div>
@else
    <div class="shop-block-one">
        <div class="inner-box">
            <x-product.wishlist-button :product="$product" />
            <div class="image-box">
                <img src="{{ getImageSrc('product', $product->main_image ?? '') }}" alt="">
            </div>
            <div class="lower-content">
                <span class="text">{{ __($product->categories()->first()->name ?? '') }}</span>
                <ul class="rating-list">
                    @php echo displayRating($product->avg_rating_calc) @endphp
                    <li class="rating-list__item">
                        <span class="rating-list__text">
                            ({{ getAmount($product->avg_rating_calc) }})
                        </span>
                    </li>
                </ul>
                <h4><a href="{{ route('product.details', $product->slug) }}">{{ __($product->name) }}</a></h4>
                <div class="price">
                    <x-product.price :product="$product" :variations="$product->variations" />
                </div>
                <x-product.card.cart-btn class="w-100 btn btn--sm btn--base" :product="$product" />
            </div>
        </div>
    </div>
@endif
