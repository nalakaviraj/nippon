@php
    $bestDealsContent = getContent('limited_stock.content', true);
    $products = App\Models\Product::active()
        ->limitedStock()
        ->with([
            'offers' => function ($offer) {
                $offer->running()->orderBy('end_at');
            },
            'variations',
        ])
        ->limit(10)
        ->get();
@endphp

<section class="limited-stock py-120">
    <div class="container">
        <div class="section-heading style-left">
            <span class="section-heading__tagline">
                {{ __($bestDealsContent?->data_values?->tag ?? '') }}
            </span>
            <div class="section-heading__inner">
                <h2 class="section-heading__title">
                    {{ __($bestDealsContent?->data_values?->title ?? '') }}
                </h2>
                <a class="section-heading__viewmore" href="{{ url($bestDealsContent?->data_values?->button_url ?? '') }}">
                    {{ __($bestDealsContent?->data_values?->button ?? '') }}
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

        <div class="limited-stock-slider">
            @foreach ($products as $product)
                @php
                    $offer = $product->offers->first();
                    $discountLabel = $offer ? '-' . $offer->showOfferAmount() : null;
                    $wishActive = inWishlist($product->id);
                @endphp
                <div class="limited-stock-slider__slide">
                    <div class="product-card3">
                        <div class="product-card3__thumb">
                            <img src="{{ getImageSrc('product', $product->main_image ?? '') }}"
                                alt="{{ __($product->name) }}">
                        </div>
                        <div class="product-card3__content">
                            <div class="product-card3__content-body">
                                <div class="product-card3__action">
                                    <ul class="rating-list">
                                        @php echo displayRating($product->avg_rating_calc) @endphp
                                        <li class="rating-list__item">
                                            <span class="rating-list__text">
                                                ({{ getAmount($product->total_review_calc) }})
                                            </span>
                                        </li>
                                    </ul>
                                    @if ($discountLabel)
                                        <span class="product-card3__discount">{{ $discountLabel }}</span>
                                    @endif
                                </div>
                                <h5 class="product-card3__title">
                                    <a href="{{ route('product.details', $product->slug) }}" tabindex="0">
                                        {{ __($product->name) }}
                                    </a>
                                </h5>
                                <h6 class="product-card3__price">
                                    <x-product.price :product="$product" :variations="$product->variations" />
                                    <input type="hidden" name="amount" tabindex="0">
                                </h6>
                            </div>
                            <div class="product-card3__content-footer">
                                @if ($product->isGrouped() || $product->isVariable())
                                    <a href="{{ route('product.details', $product->slug) }}"
                                        class="w-100 btn btn--sm btn--base" tabindex="0">
                                        @lang('View Details')
                                    </a>
                                @else
                                    <input type="hidden" class="quantityInput" name="quantity" value="1"
                                        tabindex="0">
                                    <button type="button" class="addProductToCart w-100 btn btn--sm btn--base"
                                        data-slug="{{ $product->slug }}" tabindex="0">
                                        @lang('Add to Cart')
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@pushOnce('script', 'countdown-script')
    <script>
        (function($) {
            'use strict';

            function pad(num) {
                return String(num).padStart(2, '0');
            }

            function parseCountdownDate(raw) {
                if (!raw) return null;
                var trimmed = String(raw).trim();
                if (/^\d+$/.test(trimmed)) {
                    if (trimmed.length === 10) return new Date(Number(trimmed) * 1000);
                    if (trimmed.length === 13) return new Date(Number(trimmed));
                }
                if (/^\d{4}[-/]\d{2}[-/]\d{2}/.test(trimmed)) {
                    return new Date(trimmed.replace(' ', 'T'));
                }
                if (/^\d{2}[/-]\d{2}[/-]\d{4}/.test(trimmed)) {
                    var parts = trimmed.split(' ');
                    var d = parts[0].split(/[/-]/);
                    var timeRaw = parts.slice(1).join(' ');
                    var timeMatch = timeRaw.match(/(\d{1,2})(?::(\d{2}))?(?::(\d{2}))?\s*(AM|PM)?/i);
                    var hour = Number(timeMatch?.[1] || 0);
                    var minute = Number(timeMatch?.[2] || 0);
                    var second = Number(timeMatch?.[3] || 0);
                    var meridian = (timeMatch?.[4] || '').toUpperCase();
                    if (meridian === 'PM' && hour < 12) hour += 12;
                    if (meridian === 'AM' && hour === 12) hour = 0;

                    var p1 = Number(d[0]);
                    var p2 = Number(d[1]);
                    var year = Number(d[2]);
                    var day, month;

                    if (p1 > 12) {
                        day = p1;
                        month = p2;
                    } else if (p2 > 12) {
                        month = p1;
                        day = p2;
                    } else {
                        day = p1;
                        month = p2;
                    }

                    return new Date(year, month - 1, day, hour, minute, second);
                }
                return new Date(trimmed);
            }

            function renderCountdown($el, msLeft) {
                if (msLeft < 0) msLeft = 0;
                var totalSeconds = Math.floor(msLeft / 1000);
                var days = Math.floor(totalSeconds / 86400);
                var hours = Math.floor((totalSeconds % 86400) / 3600);
                var minutes = Math.floor((totalSeconds % 3600) / 60);
                var seconds = totalSeconds % 60;

                $el.text(
                    pad(days) + ' : ' + pad(hours) + ' : ' + pad(minutes) + ' : ' + pad(seconds)
                );
            }

            function initCountdown($el) {
                var raw = $el.data('countdown');
                var target = parseCountdownDate(raw);
                if (!target || isNaN(target.getTime())) return;

                function tick() {
                    var now = new Date().getTime();
                    var diff = target.getTime() - now;
                    renderCountdown($el, diff);
                    if (diff <= 0) {
                        clearInterval(timer);
                    }
                }

                tick();
                var timer = setInterval(tick, 1000);
            }

            $('.cs-countdown').each(function() {
                initCountdown($(this));
            });
        })
        (jQuery);
    </script>
@endPushOnce
