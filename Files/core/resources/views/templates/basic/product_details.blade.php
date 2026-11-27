@extends('Template::layouts.frontend')

@section('content')
    <section class="product-details my-120">
        <div class="container">
            <div class="product-details__content">
                <div class="row gy-4">
                    <div class="col-lg-6">
                        <x-product.media :product="$product" :selectedVariation="$selectedVariation" />
                    </div>
                    <div class="col-lg-6">
                        <div class="product-details__main">
                            <form method="POST" action="{{ route('product.to_cart', $product->slug) }}" class="productCartForm">
                                @csrf

                                @if ($product->categories->isNotEmpty())
                                    <span class="product-details__cat">
                                        {{ __($product->categories->first()->name) }}
                                    </span>
                                @endif

                                <h3 class="product-details__title">
                                    {{ __($product->name) }}
                                </h3>

                                <p class="product-details__desc">
                                    {{ __($product?->short_description ?? '') }}
                                </p>

                                <div class="product-details__wrapper">
                                    <h3 class="product-details__amount">
                                        <x-product.price :product="$product" :variations=$variations :selectedVariation=$selectedVariation />
                                    </h3>
                                    <x-product.ratings :product="$product" />
                                </div>

                                <ul class="product-details-info">
                                    @if ($product->brand?->name)
                                        <li class="product-details-info__item">
                                            <span class="label">
                                                @lang('Brand')
                                            </span>
                                            <span class="value">
                                                {{ __($product->brand->name) }}
                                            </span>
                                        </li>
                                    @endif
                                    <x-product.categories :categories="$product->categories" />
                                    <x-product.sku :product="$product" :selectedVariation="$selectedVariation" />
                                    @if ($product->show_tax && $product->tax_status == 'taxable')
                                        <x-product.tax :product="$product" />
                                    @endif
                                    <x-product.inventory :product="$product" :variations="$variations" :selectedVariation="$selectedVariation" />
                                </ul>

                                <x-product.attributes :product="$product" />

                                @if (!$product->isGrouped())
                                    <x-product.qty-input :product="$product" :variations="$variations" :selectedVariation="$selectedVariation" />
                                @endif

                                @if ($product->isGrouped())
                                    <x-product.group :product=$product />
                                @endif
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <nav class="nav-horizontal mb-4" role="tablist">
                <button class="nav-horizontal__btn prev"><i class="las la-angle-left"></i></button>
                <button class="nav-horizontal__btn next"><i class="las la-angle-right"></i></button>
                <ul class="nav-horizontal-menu">
                    <li class="nav-horizontal-menu__item">
                        <button class="product-details-tab__btn active" id="pills-description-tab" data-bs-toggle="pill" data-bs-target="#pills-description" type="button">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-book-icon lucide-book">
                                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H19a1 1 0 0 1 1 1v18a1 1 0 0 1-1 1H6.5a1 1 0 0 1 0-5H20">
                                </path>
                            </svg>
                            @lang('Description')
                        </button>
                    </li>
                    <li class="nav-horizontal-menu__item">
                        <button class="product-details-tab__btn" id="pills-review-tab" data-bs-toggle="pill" data-bs-target="#pills-review" type="button">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-astroid-icon lucide-astroid">
                                <path d="M12.983 21.186a1 1 0 0 1-1.966 0 10 10 0 0 0-8.203-8.203 1 1 0 0 1 0-1.966 10 10 0 0 0 8.203-8.203 1 1 0 0 1 1.966 0 10 10 0 0 0 8.203 8.203 1 1 0 0 1 0 1.966 10 10 0 0 0-8.203 8.203" />
                            </svg>
                            @lang('Reviews')
                            ({{ getAmount($product->total_review_calc) }})
                        </button>
                    </li>
                    <li class="nav-horizontal-menu__item">
                        <button class="product-details-tab__btn" id="pills-spec-tab" data-bs-toggle="pill" data-bs-target="#pills-spec" type="button">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-sliders-horizontal-icon lucide-sliders-horizontal">
                                <path d="M10 5H3" />
                                <path d="M12 19H3" />
                                <path d="M14 3v4" />
                                <path d="M16 17v4" />
                                <path d="M21 12h-9" />
                                <path d="M21 19h-5" />
                                <path d="M21 5h-7" />
                                <path d="M8 10v4" />
                                <path d="M8 12H3" />
                            </svg>
                            @lang('Specification')
                        </button>
                    </li>
                    <li class="nav-horizontal-menu__item">
                        <button class="product-details-tab__btn " id="pills-aichat-tab" data-bs-toggle="pill" data-bs-target="#pills-aichat" type="button">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-bot-message-square-icon lucide-bot-message-square">
                                <path d="M12 6V2H8" />
                                <path d="M15 11v2" />
                                <path d="M2 12h2" />
                                <path d="M20 12h2" />
                                <path d="M20 16a2 2 0 0 1-2 2H8.828a2 2 0 0 0-1.414.586l-2.202 2.202A.71.71 0 0 1 4 20.286V8a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2z" />
                                <path d="M9 11v2" />
                            </svg>
                            @lang('AI Chat')
                        </button>
                    </li>
                </ul>
            </nav>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="pills-description">
                    <div class="product-details-card">
                        <div class="product-details-card__header">
                            <h5 class="product-details-card__title">
                                @lang('Descripton')
                            </h5>
                        </div>
                        <div class="product-details-card__body">
                            @php echo $product->description @endphp
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="pills-review">
                    <x-review.index :product="$product" />
                </div>
                <div class="tab-pane fade" id="pills-spec">
                    <div class="product-details-card">
                        <div class="product-details-card__header">
                            <h5 class="product-details-card__title">
                                @lang('Specification')
                            </h5>
                        </div>
                        <div class="product-details-card__body">
                            @if (count($product->specifications->key))
                                <ul class="product-details-spec">
                                    @foreach ($product->specifications->key ?? [] as $index => $key)
                                        <li class="product-details-spec__item">
                                            <span class="label">{{ __($key) }}</span>
                                            <span class="value">{{ __($product->specifications->value[$index]) }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <div class="text-center">
                                    <h4>@lang('No specification found')</h4>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="tab-pane fade" id="pills-aichat">
                    <div class="ai-chat-box" data-product-id="{{ $product->id }}">
                        <!-- Messages -->
                        <div class="ai-chat-messages" id="aiChatMessages">
                            <div class="ai-message ai-message-ai">
                                <div class="ai-bubble">
                                    @lang('Hi! Ask me anything about this product') 👋
                                </div>
                            </div>
                        </div>

                        <!-- Input -->
                        <div class="ai-chat-input">
                            <input type="text" id="aiChatInput" placeholder="Ask for summary, pros/cons...">
                            <button id="aiChatSend">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M21.5973 2.54257C21.1299 2.03918 20.397 1.85063 19.6968 1.78314C18.9611 1.71223 18.08 1.75939 17.1313 1.88382C15.2288 2.13337 12.9302 2.71102 10.7222 3.42176C8.51281 4.13295 6.35914 4.98865 4.74626 5.80847C3.94355 6.21648 3.24734 6.62932 2.74121 7.02586C2.48919 7.22331 2.25922 7.436 2.08623 7.66237C1.92123 7.87829 1.74764 8.18549 1.75002 8.55582C1.75629 9.5279 2.41829 10.2149 3.12327 10.676C3.84284 11.1467 4.77998 11.5014 5.71161 11.7792C6.65324 12.06 7.64346 12.2776 8.49473 12.454C8.55052 12.4655 8.66203 12.4886 8.79867 12.5168C9.31323 12.6231 9.57051 12.6763 9.81237 12.6039C10.0542 12.5315 10.2402 12.3456 10.612 11.9737L14.2929 8.29289C14.6834 7.90237 15.3166 7.90237 15.7071 8.29289C16.0976 8.68342 16.0976 9.31659 15.7071 9.70711L12.2745 13.1397C11.8954 13.5188 11.7059 13.7083 11.6342 13.9543C11.5624 14.2003 11.6203 14.4614 11.736 14.9837C12.1844 17.0084 12.5738 18.6815 12.9623 19.8071C13.1892 20.4645 13.4445 21.0336 13.7678 21.4533C14.1052 21.8913 14.5642 22.2222 15.1683 22.2489C15.5444 22.2655 15.8571 22.0938 16.0715 21.9344C16.2975 21.7666 16.51 21.5414 16.7071 21.2953C17.1031 20.8005 17.5192 20.1159 17.9332 19.3247C18.7652 17.7347 19.6462 15.6028 20.3917 13.4096C21.1368 11.2173 21.7577 8.9306 22.0568 7.0301C22.206 6.0823 22.2798 5.20207 22.2388 4.46477C22.1999 3.76556 22.0509 3.03106 21.5973 2.54257Z" fill="currentColor"></path>
                                </svg>
                                {{-- <i class="fa-solid fa-wand-magic-sparkles"></i> --}}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-product.misc.up-sells :product="$product" />
    <x-product.misc.cross-sells :product="$product" />
@endsection

@push('modal')
    <div class="modal custom--modal fade" id="productShareModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title mb-0">
                        @lang('Share With')
                    </h5>
                    <button type="button" class="btn btn--sm btn-soft--dark btn--close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    @php
                        $shareUrl = urlencode(route('product.details', $product->slug));
                        $shareTitle = urlencode($product->name);
                    @endphp

                    <div class="jss-share">
                        <ul class="jss-share-list">
                            <li class="jss-share__item">
                                <a class="jss-share-list__link" href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                            </li>
                            <li class="jss-share__item">
                                <a class="jss-share-list__link" href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareTitle }}" target="_blank">
                                    <i class="fab fa-x-twitter"></i>
                                </a>
                            </li>
                            <li class="jss-share__item">
                                <a class="jss-share-list__link" href="https://www.linkedin.com/shareArticle?mini=true&url={{ $shareUrl }}&title={{ $shareTitle }}" target="_blank">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                            </li>
                            <li class="jss-share__item">
                                <a class="jss-share-list__link" href="https://pinterest.com/pin/create/button/?url={{ $shareUrl }}&media={{ $shareUrl }}&description={{ $shareTitle }}" target="_blank">
                                    <i class="fab fa-pinterest-p"></i>
                                </a>
                            </li>
                        </ul>
                        <div class="jss-share-divider">
                            <span>@lang('Or Share with link')</span>
                        </div>
                        <div class="input-group input--group input--group-copy">
                            <input class="form-control form--control copy-input" type="text" value="{{ url()->current() }}" readonly="">
                            <button class="btn btn--icon btn--base copy-btn" type="button">
                                <i class="las la-copy"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal custom--modal fade" id="aiReviewSummaryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="aiReviewSummaryModalLabel">@lang('AI Review Summary')</h5>
                    <button type="button" class="btn btn--sm btn--close btn-soft--secondary" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body">
                    <div id="aiSummaryContent" class="text-center">
                        <div class="mb-3">
                            <i class="las la-robot"></i>
                        </div>
                        <h6 class="mb-1">@lang('Summary will appear here')</h6>
                        <p class="fs-14 mb-0">@lang('Click the AI Summary button to generate.')</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endpush

@php
    $rawProductVariations = \App\Models\ProductVariation::where('product_id', $product->id)->with('stockUnit')->get();
@endphp

@push('script')
    <script>
        'use strict';
        (function($) {
            $(".product-details-thumb-slider").slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                arrows: false,
                dots: false,
                fade: true,
                asNavFor: ".product-details-prev-slider",
            });


            $(".product-details-prev-slider").slick({
                slidesToShow: 3,
                slidesToScroll: 1,
                asNavFor: ".product-details-thumb-slider",
                arrows: true,
                focusOnSelect: true,
                prevArrow: '<button type="button" class="slick-prev"><i class="las la-arrow-left"></i></button>',
                nextArrow: '<button type="button" class="slick-next"><i class="las la-arrow-right"></i></button>',
                responsive: [{
                        breakpoint: 1200,
                        settings: {
                            slidesToShow: 3,
                            slidesToScroll: 1,
                        },
                    },
                    {
                        breakpoint: 991,
                        settings: {
                            slidesToShow: 3,
                            slidesToScroll: 1,
                        },
                    },
                    {
                        breakpoint: 768,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 1,
                        },
                    },
                    {
                        breakpoint: 676,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 1,
                        },
                    },
                    {
                        breakpoint: 460,
                        settings: {
                            slidesToShow: 2,
                            slidesToScroll: 1,
                        },
                    },
                ],
            });

        })(jQuery);
    </script>

    <script>
        'use strict';
        (function($) {
            const rawProductVariations = @php echo json_encode($rawProductVariations->each->append('images_src')->toArray(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); @endphp;

            const attributeValueImages = @php
                $map = [];
                foreach ($product->attributes as $__attr) {
                    foreach ($__attr->values as $__val) {
                        if (!empty($__val->image)) {
                            $map[$__val->id] = getImage(getFilePath('productAttribute') . '/' . $__val->image, getFileSize('productAttribute'));
                        }
                    }
                }
                echo json_encode($map, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            @endphp;

            let selectedValues = {};

            $('input[type=radio].attribute-selector:checked').each(function() {
                let value = $(this).val();
                let name = $(this).attr('name');
                selectedValues[name] = parseInt(value);
            });

            $('select.attribute-selector').each(function() {
                let value = $(this).val();
                let name = $(this).attr('name');
                selectedValues[name] = parseInt(value);
            });

            $('.product-details__image-text-box.selected, .product-details__color-box.selected, .product-details__image-box.selected')
                .each(function() {
                    const $box = $(this);
                    const $grp = $box.closest('[data-attribute-id]');
                    const aid = $grp.data('attribute-id');
                    const val = $box.data('value');
                    selectedValues[`attribute_${aid}`] = parseInt(val);
                });

            $(document).on('click', '.product-details__image-text-box, .product-details__color-box, .product-details__image-box, .product-details__color-text-box', function() {
                let $box = $(this);
                if ($box.hasClass('product-details__color-box') && $box.parent().hasClass('product-details__color-text-box')) {
                    $box = $box.parent();
                }
                const $grp = $box.closest('[data-attribute-id]');
                const aid = $grp.data('attribute-id');
                const val = $box.data('value');

                $grp.find('.attribute-selector, .product-details__color-box').removeClass('selected');
                $box.addClass('selected');
                $box.find('.product-details__color-box').addClass('selected');
                $grp.find(`input[name="attribute_values[${aid}]"]`).val(val);
                selectedValues[`attribute_${aid}`] = parseInt(val);
                checkForMatchingVariation();
            });


            $(document).on('change', 'select.attribute-selector, input[type=radio].attribute-selector', function() {
                const nm = $(this).attr('name');
                const vl = $(this).val();
                selectedValues[nm] = parseInt(vl);
                checkForMatchingVariation();
            });

            function checkForMatchingVariation() {
                const selIds = Object.values(selectedValues).sort((a, b) => a - b);
                const matched = rawProductVariations.find(v => {
                    const av = [...v.attribute_values].sort((a, b) => a - b);
                    return JSON.stringify(av) === JSON.stringify(selIds);
                });

                $('.sku-block').addClass('d-none');

                if (matched) {
                    let regularPrice = parseFloat(matched.regular_price);
                    let actualPrice = parseFloat(matched.price);
                    let hasDiscount = actualPrice < regularPrice;

                    const priceHtml = hasDiscount ?
                        `<del>${showAmount(regularPrice)}</del> <span>${showAmount(actualPrice)}</span>` :
                        `<span>${showAmount(actualPrice)}</span>`;

                    $('[name="amount"]').val(actualPrice);
                    $('[data-price]').html(`${priceHtml}`);
                    $('[data-price]').attr('data-price', actualPrice);
                    if (matched.sku) {
                        $('.sku-block').removeClass('d-none');
                        $('.sku-text').text(matched.sku);
                    }

                    let stockMessage = '';
                    if (matched.display_stock_quantity == 1) {
                        stockMessage = `<span class="label">@lang('Quantity')</span>` +
                            `<span class="value">${matched.stock_quantity} ${matched.stock_unit.name}</span>`;
                    } else {
                        stockMessage = `<span class="label">@lang('Availability')</span>` +
                            `<span class="value">${matched.stock_quantity > 0 ? "@lang('In Stock')" : "@lang('Out of Stock')"}</span>`;
                    }

                    if (matched.inventory_type == 1) {
                        $('.showStockQty').html(stockMessage).removeClass('d-none');
                    } else {
                        $('.showStockQty').html('').addClass('d-none');
                    }

                    let buyDisabled = (matched.stock_quantity <= matched.min_stock_quantity) && (matched
                        .low_stock_activity == {{ \App\Constants\Status::LOW_STOCK_DISABLE_BUY_BUTTON }});
                    if (buyDisabled) {
                        $('.qtyInput').find('.qtyDecrease').attr('disabled', true);
                        $('.qtyInput').find('.qtyValue').attr('disabled', true);
                        $('.qtyInput').find('.qtyIncrease').attr('disabled', true);
                        $('.qtyInput').find('.qtyAddCartBtn').attr('disabled', true);
                    } else {
                        $('.qtyInput').find('.qtyDecrease').removeAttr('disabled');
                        $('.qtyInput').find('.qtyValue').removeAttr('disabled');
                        $('.qtyInput').find('.qtyIncrease').removeAttr('disabled');
                        $('.qtyInput').find('.qtyAddCartBtn').removeAttr('disabled');
                    }


                    let productImages = [];
                    if (matched.images_src.length >= 1) {
                        productImages = matched.images_src;
                    } else {
                        const valueImages = Object.values(selectedValues)
                            .map(id => attributeValueImages[id])
                            .filter(Boolean);
                        if (valueImages.length > 0) {
                            productImages = valueImages;
                        } else {
                            productImages = @php echo json_encode($product->main_images_src, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); @endphp;
                        }
                    }

                    const $mainSlider = $('.product-details-thumb-slider');
                    const $thumbSlider = $('.product-details-prev-slider');

                    if ($mainSlider.hasClass('slick-initialized')) {
                        $mainSlider.slick('unslick');
                    }

                    if ($thumbSlider.hasClass('slick-initialized')) {
                        $thumbSlider.slick('unslick');
                    }

                    let mainSlider = ``;
                    let thumbSlider = ``;

                    $.each(productImages, function(i, image) {
                        mainSlider += `
                            <div class="product-details-thumb-slider__slide">
                                <img src="${image}" alt="img">
                            </div>`;

                        thumbSlider += `
                            <div class="product-details-prev-slider__slide">
                                <img src="${image}" alt="img">
                            </div>`;
                    });

                    $('.product-details-thumb-slider').html(mainSlider);
                    $('.product-details-prev-slider').html(thumbSlider);

                    $mainSlider.html(mainSlider).slick({
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        arrows: false,
                        dots: false,
                        fade: true,
                        asNavFor: ".product-details-prev-slider",
                    });

                    $thumbSlider.html(thumbSlider).slick({
                        slidesToShow: 3,
                        slidesToScroll: 1,
                        asNavFor: ".product-details-thumb-slider",
                        arrows: true,
                        focusOnSelect: true,
                        prevArrow: '<button type="button" class="slick-prev"><i class="las la-arrow-left"></i></button>',
                        nextArrow: '<button type="button" class="slick-next"><i class="las la-arrow-right"></i></button>',
                        responsive: [{
                                breakpoint: 1200,
                                settings: {
                                    slidesToShow: 3,
                                    slidesToScroll: 1,
                                },
                            },
                            {
                                breakpoint: 991,
                                settings: {
                                    slidesToShow: 3,
                                    slidesToScroll: 1,
                                },
                            },
                            {
                                breakpoint: 768,
                                settings: {
                                    slidesToShow: 2,
                                    slidesToScroll: 1,
                                },
                            },
                            {
                                breakpoint: 676,
                                settings: {
                                    slidesToShow: 2,
                                    slidesToScroll: 1,
                                },
                            },
                            {
                                breakpoint: 460,
                                settings: {
                                    slidesToShow: 2,
                                    slidesToScroll: 1,
                                },
                            },
                        ],
                    });
                }
            }


            $('.productCartForm').on('submit', function(e) {
                e.preventDefault();

                const $form = $(this);
                const actionUrl = $form.attr('action');
                const formData = $form.serialize();

                $.ajax({
                    url: actionUrl,
                    method: 'POST',
                    data: formData,
                    success: function(response) {
                        $.each(response, function(key, res) {
                            notify(res.status, res.message);
                            PubSub.publish('addedToCart', res);
                            PubSub.publish('cartCountChanged', res.cart_count);
                        });
                    },
                    error: function(xhr) {
                        notify(xhr.responseJSON?.error || 'Something went wrong!');
                    }
                });
            });



            const recentlyViewedLimit = 12 * 1;

            const product = {
                pdi: $('.productId').data('pid'),
                pna: $('.productTitle').text().trim(),
                plink: window.location.href,
                pima: $('.productMainImg').first().attr('src'),
                date: Date.now()
            };

            addToRecentlyViewed(product);

            function addToRecentlyViewed(product) {
                let viewedProducts = JSON.parse(localStorage.getItem("recentlyViewedGift")) || [];

                viewedProducts = viewedProducts.filter(item => item.pdi !== product.pdi);

                viewedProducts.unshift(product);

                if (viewedProducts.length > recentlyViewedLimit) {
                    viewedProducts.pop();
                }

                localStorage.setItem("recentlyViewedGift", JSON.stringify(viewedProducts));
            }

            window.loadMagnificPopup = function() {
                $('.galleryGroup').each(function() {
                    $(this).magnificPopup({
                        delegate: 'a',
                        type: 'image',
                        gallery: {
                            enabled: true
                        }
                    });
                });
            }

            $('.copyBtn').on('click', function(e) {
                e.preventDefault();

                var copyInput = $(this).closest('.input--group').find('input');
                var textToCopy = copyInput.val();

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(textToCopy)
                        .then(function() {
                            notify('success', 'Copied to clipboard!');
                        })
                        .catch(function(err) {
                            fallbackCopy(copyInput[0]);
                        });
                } else {
                    fallbackCopy(copyInput[0]);
                }
            });

            function fallbackCopy(input) {
                input.select();
                input.setSelectionRange(0, 99999);

                try {
                    document.execCommand('copy');
                    notify('success', 'Copied to clipboard!');
                } catch (err) {
                    notify('error', 'Failed to copy.');
                }
                input.blur();
            }
        })(jQuery);
    </script>

    <script>
        'use strict';
        (function($) {
            const summaryContent = $('#aiSummaryContent');

            function renderLoading() {
                summaryContent.html(`
                    <div class="text-center">
                        <div class="mb-3"><i class="las la-spinner la-spin"></i></div>
                        <h6 class="mb-2">@lang('Generating summary')</h6>
                        <p class="mb-0">@lang('Please wait a moment')</p>
                    </div>
                `);
            }

            function escapeHtml(text) {
                return $('<div>').text(text || '').html();
            }

            function renderError(message) {
                const safeMessage = escapeHtml(message);
                summaryContent.html(`
                    <div class="text-center">
                        <div class="mb-3"><i class="las la-exclamation-triangle"></i></div>
                        <h6 class="mb-2">@lang('Unable to generate summary')</h6>
                        <p class="mb-0">${safeMessage}</p>
                    </div>
                `);
            }

            function renderSummary(text, meta) {
                const safeText = escapeHtml(text);
                let metaText = '';

                if (meta && meta.total_reviews) {
                    const avg = meta.avg_rating ? ` ${meta.avg_rating}/5` : '';
                    metaText =
                        `<strong>@lang('Based on')</strong> ${meta.total_reviews} @lang('reviews')${avg ? ',' : ''}${avg}`;
                }

                summaryContent.html(`
                    <div class="ai-summary-wrap">
                        ${metaText ? `<p class="ai-summary-meta">${metaText}</p>` : ''}
                        <p class="ai-summary-text">${safeText}</p>
                    </div>
                `);
            }

            $(document).on('click', '.ai-summary-btn', function() {
                const $btn = $(this);
                const productId = $(this).data('product-id');
                if (!productId) {
                    notify('error', "@lang('Product not found')");
                    return;
                }

                $btn.attr('disabled', true).addClass('disabled');
                renderLoading();

                $.ajax({
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    },
                    url: "{{ route('product.ai.review.summary') }}",
                    method: "POST",
                    data: {
                        product_id: productId
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            const summary = response.data?.summary || '';
                            renderSummary(summary, response.data?.meta || {});
                            return;
                        }

                        renderError(extractMessage(response?.message));
                    },
                    error: function(xhr) {
                        renderError(extractMessage(xhr.responseJSON?.message));
                    },
                    complete: function() {
                        $btn.removeAttr('disabled').removeClass('disabled');
                    }
                });
            });

            function extractMessage(message) {
                if (!message) {
                    return "@lang('Something went wrong')";
                }

                if (Array.isArray(message)) {
                    return message.join("\n");
                }

                if (typeof message === 'object') {
                    const keys = Object.keys(message);
                    if (keys.length) {
                        const value = message[keys[0]];
                        if (Array.isArray(value)) {
                            return value.join("\n");
                        }
                        if (value) {
                            return value;
                        }
                    }
                }

                return message;
            }
        })(jQuery);
    </script>
@endpush

@push('script')
    <script>
        'use strict';
        (function($) {
            const $chatBox = $('.ai-chat-box');
            const $messages = $('#aiChatMessages');
            const $input = $('#aiChatInput');
            const $sendBtn = $('#aiChatSend');
            const productId = $chatBox.data('product-id');

            function escapeHtml(text) {
                return $('<div>').text(text || '').html();
            }

            function appendMessage(text, type) {
                const safeText = escapeHtml(text);
                const msgHtml = `
                    <div class="ai-message ai-message-${type}">
                        <div class="ai-bubble" style="white-space: pre-line;">${safeText}</div>
                    </div>
                `;
                $messages.append(msgHtml);
                scrollToBottom();
            }

            function appendLoading() {
                const loadingHtml = `
                    <div class="ai-message ai-message-ai ai-message-loading">
                        <div class="ai-bubble">
                            <i class="las la-spinner la-spin"></i> @lang('Thinking...')
                        </div>
                    </div>
                `;
                $messages.append(loadingHtml);
                scrollToBottom();
            }

            function removeLoading() {
                $messages.find('.ai-message-loading').remove();
            }

            function scrollToBottom() {
                $messages.scrollTop($messages[0].scrollHeight);
            }

            function sendMessage() {
                if (!productId) {
                    notify('error', "@lang('Product not found')");
                    return;
                }

                const message = ($input.val() || '').trim();
                if (!message) {
                    return;
                }

                appendMessage(message, 'user');
                $input.val('');
                $sendBtn.attr('disabled', true).addClass('disabled');
                appendLoading();

                $.ajax({
                    headers: {
                        "X-CSRF-TOKEN": "{{ csrf_token() }}",
                    },
                    url: "{{ route('product.ai.chat') }}",
                    method: "POST",
                    data: {
                        product_id: productId,
                        message: message
                    },
                    success: function(response) {
                        removeLoading();
                        if (response.status === 'success') {
                            appendMessage(response.data?.reply || "@lang('No response')", 'ai');
                            return;
                        }
                        appendMessage(extractMessage(response?.message), 'ai');
                    },
                    error: function(xhr) {
                        removeLoading();
                        appendMessage(extractMessage(xhr.responseJSON?.message), 'ai');
                    },
                    complete: function() {
                        $sendBtn.removeAttr('disabled').removeClass('disabled');
                        scrollToBottom();
                    }
                });
            }

            function extractMessage(message) {
                if (!message) {
                    return "@lang('Something went wrong')";
                }

                if (Array.isArray(message)) {
                    return message.join("\n");
                }

                if (typeof message === 'object') {
                    const keys = Object.keys(message);
                    if (keys.length) {
                        const value = message[keys[0]];
                        if (Array.isArray(value)) {
                            return value.join("\n");
                        }
                        if (value) {
                            return value;
                        }
                    }
                }

                return message;
            }

            $sendBtn.on('click', function(e) {
                e.preventDefault();
                sendMessage();
            });

            $input.on('keydown', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    sendMessage();
                }
            });
        })(jQuery);
    </script>
@endpush
