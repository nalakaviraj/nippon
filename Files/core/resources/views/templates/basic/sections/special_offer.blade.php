@php
    $specialOffer = getContent('special_offer.content', true);
    $campaign = App\Models\Campaign::where('show_on_section', Status::ENABLE)
        ->active()
        ->where('end_at', '>=', now())
        ->orderBy('start_at', 'asc')
        ->where('status', Status::ENABLE)
        ->with('products', function ($query) {
            $query->take(3);
        })
        ->first();
@endphp
@if ($campaign)
    <section class="special-offer my-120">
        <div class="container">
            <div class="section-heading style-left">
                <span class="section-heading__tagline">
                    {{ __($specialOffer?->data_values?->title ?? '') }}
                </span>
                <div class="section-heading__inner">
                    <h2 class="section-heading__title">
                        {{ __($specialOffer?->data_values?->subtitle ?? '') }}
                    </h2>
                    <a class="section-heading__viewmore" href="{{ route('products', ['campaign' => $campaign?->id]) }}">
                        {{ __($specialOffer?->data_values?->button_name ?? '') }}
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

            <div class="row">
                <div class="col-lg-9">
                    <div class="row gy-4">
                        @if ($campaign && $campaign->products->count() > 0)
                            @foreach ($campaign->products as $product)
                                <x-product.card :product="$product" showcase="special_offer_product" />
                            @endforeach
                        @endif
                    </div>
                </div>
                <div class="col-lg-3">
                    <div class="special-offer-sidebar bg-img"
                        data-background-image="{{ asset(activeTemplate(true) . 'images/thumbs/special-offer-thumb.jpg') }}">
                        <div class="special-offer-sidebar__body">
                            <h3 class="special-offer-sidebar__title" data-highlight-position="[1,2]">
                                {{ __($campaign?->description ?? '') }}
                            </h3>
                            <a class="btn btn--sm btn--base"
                                href="{{ route('products', ['campaign' => $campaign?->id]) }}">
                                @lang('Shop Now')
                            </a>
                        </div>
                        <div class="special-offer-sidebar__footer">
                            <ul class="timer" id="timer" data-end-time="{{ $campaign?->end_at }}">
                                <li class="timer-item timer-day" id="days">
                                    <h4 class="value">339</h4>
                                    <span class="label">Days</span>
                                </li>
                                <li class="timer-item timer-hour" id="hours">
                                    <h4 class="value">08</h4>
                                    <span class="label">Hours</span>
                                </li>
                                <li class="timer-item timer-minute" id="minutes">
                                    <h4 class="value">28</h4>
                                    <span class="label">Minutes</span>
                                </li>
                                <li class="timer-item timer-second" id="seconds">
                                    <h4 class="value">51</h4>
                                    <span class="label">Seconds</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
