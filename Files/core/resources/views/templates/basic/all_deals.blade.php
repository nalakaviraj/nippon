@extends('Template::layouts.frontend')
@section('content')
    @php
        $dealContent = getContent('deals.content', true);
        $products = App\Models\Product::active()
            ->deals()
            ->get();
    @endphp

    <section class="deals-section py-120 my-120">
        <div class="container">
            <div class="sec-title mb_30">
                <div class="left-column">
                    <h2>{{ __($dealContent?->data_values?->title ?? 'Deals') }}</h2>
                    <div class="timer">
                        <div class="cs-countdown" data-countdown="{{ $dealContent?->data_values?->countdown ?? '' }}"></div>
                    </div>
                    <p>{{ __($dealContent?->data_values?->countdown_end_title ?? '') }}</p>
                </div>
            </div>

            <div class="row gy-4 justify-content-center">
                @foreach ($products as $product)
                    <div class="col-xl-4 col-lg-6 col-md-12 col-sm-12 deals-block">
                        <x-product.card :product="$product" showcase="deal" />
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
