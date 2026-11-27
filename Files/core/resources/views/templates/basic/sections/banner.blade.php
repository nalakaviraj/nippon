@php
    $bannerElement = getContent('banner.element', false, orderById: true);
@endphp
<section class="banner">
    <div class="banner-body">
        <div class="banner-slider">
            @foreach ($bannerElement as $banner)
                <div class="banner-slider__slide">
                    <div class="banner-slider-item bg-img"
                        data-background-image="{{ frontendImage('banner', $banner?->data_values?->image ?? '', '1920x700') }}">
                        <div class="banner-slider-item__main">
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <div class="banner-slider-item__content">
                                            <span class="banner-slider-item__tagline">
                                                {{ __($banner?->data_values?->tag ?? '') }}
                                            </span>
                                            <h1 class="banner-slider-item__title"
                                                data-highlight-position="{{ $banner?->data_values?->highlight_position ?? 0 }}">
                                                {{ __($banner?->data_values?->heading ?? '') }}
                                            </h1>

                                            <p class="banner-slider-item__desc">
                                                {{ __($banner?->data_values?->short_description ?? '') }}
                                            </p>

                                            <a class="btn btn--base"
                                                href="{{ url($banner?->data_values?->click_url ?? '#') }}">
                                                {{ __($banner?->data_values?->button_text ?? '') }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
