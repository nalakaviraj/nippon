@php
    $topProductContent = getContent('top_selling_product.content', true);
    $products = App\Models\Product::topSelling();
@endphp

<section class="top-selling my-120">
    <div class="container">
        <div class="section-heading style-left">
            <span class="section-heading__tagline">
                {{ __($topProductContent?->data_values?->tag ?? '') }}
            </span>
            <div class="section-heading__inner">
                <h2 class="section-heading__title">
                    {{ __($topProductContent?->data_values?->title ?? '') }}
                </h2>
                <a class="section-heading__viewmore"
                    href="{{ url($topProductContent?->data_values?->button_url ?? '') }}">
                    {{ __($topProductContent?->data_values?->button ?? '') }}
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round"
                        class="lucide lucide-square-arrow-out-up-right-icon lucide-square-arrow-out-up-right">
                        <path d="M21 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h6"></path>
                        <path d="m21 3-9 9"></path>
                        <path d="M15 3h6v6"></path>
                    </svg>
                </a>
            </div>
        </div>
        <div class="top-selling-slider">
            @foreach ($products as $product)
                <div class="top-selling-slider__slide">
                    <x-product.card :product="$product" showcase="popular" :showBorder="false" />
                </div>
            @endforeach
        </div>
    </div>
</section>
