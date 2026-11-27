@php
    $request = request();
    if ($category) {
        $categories = \App\Models\Category::active()
            ->where('parent_id', $category->id)
            ->with([
                'subcategories' => function ($q) {
                    $q->active()->with([
                        'subcategories' => function ($q2) {
                            $q2->active();
                        },
                    ]);
                },
            ])
            ->get();
    } else {
        $categories = \App\Models\Category::isParent()
            ->active()
            ->with([
                'subcategories' => function ($q) {
                    $q->active()->with([
                        'subcategories' => function ($q2) {
                            $q2->active();
                        },
                    ]);
                },
            ])
            ->get();
    }

    $rating = $request->has('rating');
    $offers = \App\Models\Offer::running()->get();
    $brands = App\Models\Brand::active()->get();
@endphp

<form class="filter-form">
    <div class="filter-form__body">
        <div class="filter-form-block">
            <div class="filter-form-block__header">
                <span class="filter-form-block__label">
                    @lang('Select Vehicle')
                </span>
            </div>
            <div class="filter-form-block__body">
                <div class="form-group">
                    <select class="form-select form--select select2 vehicle-filter" name="vehicle_year" data-placeholder="@lang('Select Year')">
                        <option value="">@lang('Select Year')</option>
                        @foreach ($vehicleFilterOptions['years'] ?? [] as $year)
                            <option value="{{ $year }}" @selected(request()->vehicle_year == $year)>
                                {{ $year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <select class="form-select form--select select2 vehicle-filter" name="brand_select" data-placeholder="@lang('Select Brand')">
                        <option value="">@lang('Select Brand')</option>
                        @foreach ($vehicleFilterOptions['brands'] ?? [] as $brandId => $brandName)
                            <option value="{{ $brandId }}" @selected(request()->brand_select == $brandId)>
                                {{ $brandName }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <select class="form-select form--select select2 vehicle-filter" name="vehicle_model" data-placeholder="@lang('Car Model')">
                        <option value="">@lang('Car Model')</option>
                        @foreach ($vehicleFilterOptions['models'] ?? [] as $model)
                            <option value="{{ $model }}" @selected(request()->vehicle_model == $model)>
                                {{ $model }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <select class="form-select form--select select2 vehicle-filter" name="vehicle_engine" data-placeholder="@lang('Select Engine')">
                        <option value="">@lang('Select Engine')</option>
                        @foreach ($vehicleFilterOptions['engines'] ?? [] as $engine)
                            <option value="{{ $engine }}" @selected(request()->vehicle_engine == $engine)>
                                {{ $engine }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group mb-0">
                    <select class="form-select form--select select2 vehicle-filter" name="vehicle_engine_type" data-placeholder="@lang('Engine Type')">
                        <option value="">@lang('Engine Type')</option>
                        @foreach ($vehicleFilterOptions['engine_types'] ?? [] as $engineType)
                            <option value="{{ $engineType }}" @selected(request()->vehicle_engine_type == $engineType)>
                                {{ $engineType }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        @if ($categories->count())
            <div class="filter-form-block">
                <div class="filter-form-block__header">
                    <span class="filter-form-block__label">
                        @lang('Categories')
                    </span>
                </div>
                <div class="filter-form-block__body scrollable">
                    <ul class="filter-form-list">
                        @foreach ($categories as $category)
                            <li class="filter-form-list__item">
                                <div class="form-check form--check form--check-cat">
                                    <input class="form-check-input category-check" type="checkbox">
                                    <label class="form-check-label" data-bs-toggle="collapse" data-bs-target="#filter-cat-collapse-{{ $loop->iteration }}">
                                        {{ __($category->name ?? '') }}
                                    </label>
                                </div>

                                <div class="collapse" id="filter-cat-collapse-{{ $loop->iteration }}">
                                    <ul class="filter-form-list">
                                        @foreach ($category->subcategories as $subcategory)
                                            <li class="filter-form-list__item">
                                                @if ($subcategory->subcategories->count() > 0)
                                                    <div class="form-check form--check form--check-subcat">
                                                        <input class="form-check-input category-check" type="checkbox" name="" id="">
                                                        <label class="form-check-label" for="" data-bs-toggle="collapse" data-bs-target="#filter-subcat-collapse-{{ $loop->iteration }}">
                                                            {{ __($subcategory->name) }}
                                                        </label>
                                                    </div>
                                                    <div class="collapse" id="filter-subcat-collapse-{{ $loop->iteration }}">
                                                        <ul class="filter-form-list">
                                                            @foreach ($subcategory->subcategories as $childCategory)
                                                                <li class="filter-form-list__item">
                                                                    <div class="form-check form--check">
                                                                        <input type="checkbox" value="{{ $childCategory->slug }}" class="form-check-input category-check" name="category[]" id="cat-{{ $childCategory->id }}">
                                                                        <label class="form-check-label" for="cat-{{ $childCategory->id }}">
                                                                            {{ __($childCategory->name) }}
                                                                        </label>
                                                                    </div>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </div>
                                                @else
                                                    <div class="form-check form--check">
                                                        <input type="checkbox" value="{{ $subcategory->slug }}" class="form-check-input category-check" name="category[]" id="cat-{{ $subcategory->id }}">
                                                        <label class="form-check-label" for="cat-{{ $subcategory->id }}">
                                                            {{ __($subcategory->name) }}
                                                        </label>
                                                    </div>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @if ($brands->count())
            <div class="filter-form-block">
                <div class="filter-form-block__header">
                    <span class="filter-form-block__label">
                        @lang('Filter By Brands')
                    </span>
                </div>
                <div class="filter-form-block__body scrollable">
                    <ul class="filter-form-list">
                        @foreach ($brands as $brand)
                            <li class="filter-form-list__item">
                                <div class="form-check form--check">
                                    <input type="checkbox" value="{{ $brand->id }}" class="form-check-input" name="brand[]" id="b-{{ $brand->id }}">
                                    <label class="form-check-label" for="b-{{ $brand->id }}">{{ __($brand->name) }}</label>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="filter-form-block">
            <div class="filter-form-block__header">
                <span class="filter-form-block__label">
                    @lang('Filter by Price')
                </span>
            </div>
            <div class="filter-form-block__body">
                <div class="filter-form-range mb-3">
                    <input class="filter-form-range__input" type="number" step="any" min="0" name="min_price" value="{{ getAmount($minPrice) }}" disabled="disabled">
                    <input class="filter-form-range__input" type="number" step="any" min="0" name="max_price" value="{{ getAmount($maxPrice) }}" disabled="disabled">
                </div>

                <div id="slider-range" class="custom--slider"></div>
            </div>
        </div>

        <div class="filter-form-block">
            <div class="filter-form-block__header">
                <span class="filter-form-block__label">
                    @lang('Filter by Rating')
                </span>
            </div>
            <div class="filter-form-block__body">
                <ul class="filter-form-list">
                    @for ($i = 5; $i > 0; $i--)
                        <li class="filter-form-list__item">
                            <div class="form-check form--check">
                                <input class="form-check-input rating" name="rating" value="{{ $i }}" type="radio" id="star-{{ $i }}">
                                <x-review.ratings :rating=$i :in_filter="true" />
                            </div>
                        </li>
                    @endfor
                </ul>
            </div>
        </div>
    </div>
    <div class="filter-form__footer">
        <button class="w-100 btn btn-outline--base btn--sm mt-3 clearRating"><i class="fas fa-times-alt"></i>
            @lang('Clear')
        </button>
    </div>
</form>

@push('style')
    <style>
        .rating-list__icon-active i {
            color: #ffc107;
        }

        .rating-list__icon-disable i {
            color: #c4c4c4;
        }

        /* Ensure rating filter icons align like the template design */
        .product-widget__rating .rating-list__icon {
            margin-right: 3px;
        }
    </style>
@endpush

@push('script')
    <script>
        (function($) {
            "use strict";

            let search = `{{ request()->search ?? '' }}`;
            let sortBy = "{{ request()->sort_by ?? 'new_release' }}";
            let page = 1;
            let productsRequest = null;
            let isSliderInitialized = false;

            $(document).on('change', '[name="sort_by"]', function() {
                sortBy = $(this).val();
                fetchProducts();
            });

            $(document).on('submit', '.toolbar-search', function(e) {
                e.preventDefault();
                search = $.trim($(this).find('[name="search"]').val());
                fetchProducts();
            });

            $(document).on('click', '.pagination a', function(e) {
                e.preventDefault();
                const href = $(this).attr('href');
                if (!href || href === '#') {
                    return;
                }

                const parsedUrl = new URL(href, window.location.origin);
                page = parsedUrl.searchParams.get('page') || 1;
                fetchProducts(true);
            });

            $('[name="brand[]"]').on('change', function() {
                fetchProducts();
            });

            $(document).on('change', '.vehicle-filter', function() {
                fetchProducts();
            });

            $(document).on('change', '.category-check', function() {
                fetchProducts();
            });

            function getCheckboxArrayValue(name) {
                return $(`[name="${name}[]"]:checked`).map(function() {
                    return $(this).val();
                }).get();
            }

            $('.rating').on('change', function() {
                fetchProducts();
            });

            $('.filterBtn').on('click', function() {
                fetchProducts();
            });

            $('.clearRating').on('click', function(e) {
                e.preventDefault();
                $('.rating').prop('checked', false);
                fetchProducts();
            });

            $("#slider-range").slider({
                range: true,
                min: {{ getAmount($minPrice) }},
                max: {{ getAmount($maxPrice) }},
                values: [{{ getAmount($minPrice) }}, {{ getAmount($maxPrice) }}],
                create: function(event, ui) {
                    $('input[name=min_price]').val({{ getAmount($minPrice) }});
                    $('input[name=max_price]').val({{ getAmount($maxPrice) }});
                },
                slide: function(event, ui) {
                    $("#amount").val("{{ gs('cur_sym') }}" + ui.values[0] + " - {{ gs('cur_sym') }}" +
                        ui.values[1]);
                    $('input[name=min_price]').val(ui.values[0]);
                    $('input[name=max_price]').val(ui.values[1]);
                },
                change: function() {
                    if (!isSliderInitialized) {
                        isSliderInitialized = true;
                        return;
                    }
                    fetchProducts();
                }
            });

            $('.clear-btn').on('click', function() {
                initPriceSlider();
                fetchProducts();
            });

            function fetchProducts(pageChangeTrue = false) {
                $("#productOverlay").fadeIn(300).addClass('show');

                if (!pageChangeTrue) {
                    page = 1;
                }

                const url = "{{ route('products') }}";
                const ratingValue = $('input.rating:checked').val();
                const rating = ratingValue ? Number(ratingValue) : '';

                let minPrice = $('[name="min_price"]').val();
                let maxPrice = $('[name="max_price"]').val();
                let brand = getCheckboxArrayValue('brand');
                let brandSelect = $('[name="brand_select"]').val() || '';
                let categories = getCheckboxArrayValue('category');
                let vehicleYear = $('[name="vehicle_year"]').val() || '';
                let vehicleModel = $('[name="vehicle_model"]').val() || '';
                let vehicleEngine = $('[name="vehicle_engine"]').val() || '';
                let vehicleEngineType = $('[name="vehicle_engine_type"]').val() || '';


                minPrice = minPrice ? Number(minPrice) : '';
                maxPrice = maxPrice ? Number(maxPrice) : '';

                if (brandSelect) {
                    brand = Array.from(new Set([...brand, brandSelect]));
                }

                let data = {
                    search: search,
                    category: categories.length ? categories : null,
                    sort_by: sortBy,
                    rating: rating,
                    min_price: minPrice,
                    max_price: maxPrice,
                    brand: brand,
                    brand_select: brandSelect,
                    vehicle_year: vehicleYear,
                    vehicle_model: vehicleModel,
                    vehicle_engine: vehicleEngine,
                    vehicle_engine_type: vehicleEngineType,
                    page: page
                };

                if (productsRequest && productsRequest.readyState !== 4) {
                    productsRequest.abort();
                }

                productsRequest = $.ajax({
                    url: url,
                    type: 'GET',
                    data: data,
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#productsList').html(response.data.view);
                            const paginationHtml = response.data.pagination_view || '';
                            $('.productsPagination').html(paginationHtml ?
                                `<div class="pagination-wrapper">${paginationHtml}</div>` : '');
                        }
                    },
                    complete: function() {
                        setTimeout(function() {
                            $("#productOverlay").fadeOut(250).removeClass('show');
                        }, 250);
                    }
                });
            }
        })(jQuery);
    </script>
@endpush
