@props(['product', 'selectedVariation'])

@php
    $productImages = $product->main_images_src;
    if ($product->isVariable()) {
        if (!blank($selectedVariation?->images_src)) {
            $productImages = $selectedVariation->images_src;
        }
    }

    $discountLabel = null;
    if ($product->isOnSale() && ($product->regular_price ?? 0) > 0 && ($product->sale_price ?? 0) > 0) {
        $discountLabel =
            '-' . round((($product->regular_price - $product->sale_price) / $product->regular_price) * 100) . '%';
    } elseif ($product->isOnSale()) {
        $discountLabel = __('Sale');
    }
@endphp

<div class="product-details__gallary">
    @if ($discountLabel)
        <span class="product-details__discount">
            {{ $discountLabel }}
        </span>
    @endif
    <div class="product-details-thumb-slider">
        @foreach ($productImages as $image)
            <div class="product-details-thumb-slider__slide">
                <img src="{{ $image }}" alt="@lang('image')">
            </div>
        @endforeach
    </div>
    <div class="product-details-prev-slider">
        @foreach ($productImages as $index => $image)
            <div class="product-details-prev-slider__slide">
                <img src="{{ $image }}" alt="@lang('image')">
            </div>
        @endforeach
    </div>
</div>
