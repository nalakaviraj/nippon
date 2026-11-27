@extends('Template::layouts.frontend')
@section('content')
    <section class="my-120">
        <div class="container">
            <div class="row">
                <div class="col-xl-3">
                    <div class="offcanvas-xl offcanvas-start filter--offcanvas" tabindex="-1" id="filterOffcanvas">
                        <div class="offcanvas-header">
                            <h5 class="mb-0">@lang('Filter Products')</h5>
                            <button class="btn btn--sm  btn--close btn-soft--dark " type="button" data-bs-target="#filterOffcanvas" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body">
                            <x-product.filter :category=$category :offer=$offer :minPrice=$minPrice :maxPrice=$maxPrice :vehicleFilterOptions=$vehicleFilterOptions />
                        </div>
                    </div>
                </div>
                <div class="col-xl-9 ">
                    <div class="page-content">
                        <div class="page-content__header">
                            <div class="toolbar">
                                <div class="toolbar__left">
                                    <form class="toolbar-search" action="{{ route('products') }}" method="GET">
                                        <div class="input-group input--group">
                                            <button class="input-group-text" type="submit">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search-icon lucide-search">
                                                    <path d="m21 21-4.34-4.34"></path>
                                                    <circle cx="11" cy="11" r="8"></circle>
                                                </svg>
                                            </button>
                                            <input class="form-control form--control" type="search" name="search" value="{{ request()->search }}" placeholder="@lang('Search...')">
                                        </div>
                                    </form>
                                </div>
                                <div class="toolbar__right">
                                    <select class="form-control form--control select2 wide" name="sort_by" data-placeholder="Sort By (Default)">
                                        <option value=""></option>
                                        <option value="best_seller" {{ request()->sort_by == 'best_seller' ? 'selected' : '' }}>
                                            @lang('Most popular')</option>
                                        <option value="new_release" {{ request()->sort_by == 'new_release' ? 'selected' : '' }}>
                                            @lang('New')</option>
                                        <option value="best_seller" {{ request()->sort_by == 'best_seller' ? 'selected' : '' }}>
                                            @lang('Top Sell')</option>
                                        <option value="top_rated" {{ request()->sort_by == 'top_rated' ? 'selected' : '' }}>
                                            @lang('Top Rated')
                                        </option>
                                        <option value="low_to_high" {{ request()->sort_by == 'low_to_high' ? 'selected' : '' }}>
                                            @lang('Price Low to High')</option>
                                        <option value="high_to_low" {{ request()->sort_by == 'high_to_low' ? 'selected' : '' }}>
                                            @lang('Price High to Low')</option>
                                        <option value="discount_low_to_high" {{ request()->sort_by == 'discount_low_to_high' ? 'selected' : '' }}>
                                            @lang('Discount Low to High')</option>
                                        <option value="discount_high_to_low" {{ request()->sort_by == 'discount_high_to_low' ? 'selected' : '' }}>
                                            @lang('Discount High to Low')</option>
                                    </select>
                                    <button class="btn btn--icon btn--base d-xl-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#filterOffcanvas" aria-controls="filterOffcanvas">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-funnel-icon lucide-funnel">
                                            <path d="M10 20a1 1 0 0 0 .553.895l2 1A1 1 0 0 0 14 21v-7a2 2 0 0 1 .517-1.341L21.74 4.67A1 1 0 0 0 21 3H3a1 1 0 0 0-.742 1.67l7.225 7.989A2 2 0 0 1 10 14z">
                                            </path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="page-content__body productsData">
                            <div class="products-overlay" id="productOverlay">
                                <div class="products-overlay__loader" role="status" aria-live="polite" aria-label="@lang('Loading products')">
                                    <span class="products-overlay__pulse"></span>
                                    <span class="products-overlay__ring"></span>
                                </div>
                                <p class="products-overlay__text">@lang('Loading products...')</p>
                            </div>
                            <div id="productsList">
                                @include('Template::partials.products_data')
                            </div>
                        </div>
                        <div class="page-content__footer productsPagination">
                            @if ($products->hasPages())
                                <div class="pagination-wrapper">
                                    {{ paginateLinks($products) }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if (isset($sections->secs) && $sections->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @include('Template::sections.' . $sec)
        @endforeach
    @endif
@endsection

@push('style')
    <style>
        #product-filter-offcanvas .product-filter__header {
            display: none;
        }

        .star-rating__item i,
        .star-rating__item {
            color: #ffc107;
        }

        .star-rating__item .far {
            color: #c4c4c4;
        }

        .productsData {
            position: relative;
            -webkit-box-flex: 0;
            -ms-flex: 0 0 auto;
            flex: 0 0 auto;
        }

        .page-content {
            height: auto;
        }

        .products-overlay {
            position: absolute;
            inset: 0;
            display: none;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 10px;
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(3px);
            z-index: 20;
        }

        .products-overlay.show {
            display: flex;
        }

        .products-overlay__loader {
            width: 56px;
            height: 56px;
            position: relative;
        }

        .products-overlay__pulse,
        .products-overlay__ring {
            position: absolute;
            inset: 0;
            border-radius: 50%;
        }

        .products-overlay__pulse {
            background: radial-gradient(circle at 30% 30%, hsl(var(--base) / 0.28), hsl(var(--base) / 0.08));
            animation: productPulse 1.5s ease-in-out infinite;
        }

        .products-overlay__ring {
            border: 3px solid hsl(var(--base) / 0.2);
            border-top-color: hsl(var(--base));
            animation: productSpin .9s linear infinite;
        }

        .products-overlay__text {
            margin: 0;
            font-size: 14px;
            font-weight: 600;
            color: #1e293b;
            letter-spacing: .2px;
        }

        @keyframes productSpin {
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes productPulse {

            0%,
            100% {
                transform: scale(0.92);
                opacity: 0.7;
            }

            50% {
                transform: scale(1.05);
                opacity: 1;
            }
        }
    </style>
@endpush
