@php
    $latestProductContent = getContent('latest_product.content', true);
    $parentCategories = App\Models\Category::active()
        ->isParent()
        ->has('products')
        ->limit(7)
        ->with([
            'subcategories' => function ($q) {
                $q->active()
                    ->has('products')
                    ->with([
                        'subcategories' => function ($q) {
                            $q->active()->has('products');
                        },
                    ]);
            },
        ])
        ->get();

    $collectCategoryIds = function ($category) {
        $ids = collect([$category->id]);
        foreach ($category->subcategories as $subcategory) {
            $ids->push($subcategory->id);
            foreach ($subcategory->subcategories as $child) {
                $ids->push($child->id);
            }
        }
        return $ids->unique()->values();
    };
@endphp
<section class="latest-product my-120">
    <div class="container">
        <div class="section-heading style-left">
            <span class="section-heading__tagline">
                {{ __($latestProductContent?->data_values?->tag ?? '') }}
            </span>
            <div class="section-heading__inner">
                <h2 class="section-heading__title">
                    {{ __($latestProductContent?->data_values?->title ?? '') }}
                </h2>
                <a class="section-heading__viewmore" href="{{ url($latestProductContent?->data_values?->button_url ?? '') }}">
                    {{ __($latestProductContent?->data_values?->button ?? '') }}
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-square-arrow-out-up-right-icon lucide-square-arrow-out-up-right">
                        <path d="M21 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h6"></path>
                        <path d="m21 3-9 9"></path>
                        <path d="M15 3h6v6"></path>
                    </svg>
                </a>
            </div>
        </div>

        <div class="row gy-4">
            <div class="col-lg-3">
                <div class="latest-product-tab" role="tablist">
                    @foreach ($parentCategories as $category)
                        <button class="latest-product-tab__btn {{ $loop->iteration == 1 ? 'active' : '' }}" type="button" id="latest-cat-{{ $category->id }}-tab" data-bs-toggle="tab" data-bs-target="#latest-cat-{{ $category->id }}-tab-pane" role="tab" aria-controls="latest-cat-{{ $category->id }}-tab-pane" aria-selected="false">
                            <span class="text">
                                {{ __($category->name) }}
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-9">
                <div class="tab-content">
                    @foreach ($parentCategories as $category)
                        @php
                            $categoryIds = $collectCategoryIds($category);
                            $latestProducts = App\Models\Product::active()
                                ->whereHas('categories', function ($q) use ($categoryIds) {
                                    $q->whereIn('categories.id', $categoryIds);
                                })
                                ->latest()
                                ->with('variations')
                                ->take(3)
                                ->get();
                        @endphp
                        <div class="tab-pane fade {{ $loop->iteration == 1 ? 'show active' : '' }}" id="latest-cat-{{ $category->id }}-tab-pane" role="tabpanel" aria-labelledby="latest-cat-{{ $category->id }}-tab" tabindex="0">
                            <div class="row gy-4">
                                @foreach ($latestProducts as $product)
                                    @php
                                        $badgeText = $product->isOnSale() ? __('Sale') : __('New');
                                        $badgeClass = $product->isOnSale() ? 'hot-product' : 'discount-product';
                                        $wishActive = inWishlist($product->id);
                                    @endphp
                                    <div class="col-sm-6 col-md-4">
                                        <div class="product-card2">
                                            <div class="product-card2__header">
                                                <div class="product-card2__thumb">
                                                    <img src="{{ getImageSrc('product', $product->main_image ?? '') }}" alt="@lang('Product Image')">
                                                </div>
                                            </div>
                                            <div class="product-card2__body">
                                                <span class="product-card2__cat">
                                                    {{ $badgeText }}
                                                </span>
                                                <ul class="rating-list">
                                                    @php echo displayRating($product->avg_rating_calc) @endphp
                                                    <li class="rating-list__item">
                                                        <span class="rating-list__text">
                                                            ({{ getAmount($product->total_review_calc) }})
                                                        </span>
                                                    </li>
                                                </ul>
                                                <h5 class="product-card2__title">
                                                    <a href="{{ route('product.details', $product->slug) }}" tabindex="0">
                                                        {{ __($product->name) }}
                                                    </a>
                                                </h5>
                                                <h6 class="product-card2__price">
                                                    <x-product.price :product="$product" :variations="$product->variations" />
                                                </h6>
                                            </div>
                                            <div class="product-card2__footer">
                                                @if ($product->isGrouped() || $product->isVariable())
                                                    <a class="w-100 btn btn--sm btn--base" href="{{ route('product.details', $product->slug) }}">
                                                        @lang('View Details')<i class="icon-27"></i>
                                                    </a>
                                                @else
                                                    <input type="hidden" class="quantityInput" name="quantity" value="1">
                                                    <button type="button" class="w-100 btn btn--sm btn--base addProductToCart" data-slug="{{ $product->slug }}">
                                                        @lang('Add to Cart')<i class="icon-27"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
