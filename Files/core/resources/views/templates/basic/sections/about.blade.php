@php
    $aboutContent = getContent('about.content', true);
    $aboutElement = getContent('about.element', false, orderById: true);
@endphp

<section class="about my-120">
    <div class="container">
        <div class="row flex-wrap-reverse gy-4">
            <div class="col-lg-6">
                <div class="section-heading style-left">
                    <span class="section-heading__tagline">
                        {{ __($aboutContent?->data_values?->title ?? '') }}
                    </span>
                    <h2 class="section-heading__title">
                        {{ __($aboutContent?->data_values?->subtitle ?? '') }}
                    </h2>
                    <p class="section-heading__desc mb-3">
                        @php
                            echo $aboutContent?->data_values?->description ?? '';
                        @endphp
                    </p>
                </div>
                <div class="about-rating">
                    <img class="about-rating__thumb"
                        src="{{ frontendImage('about', $aboutContent?->data_values?->avatar_image ?? '', '255x85') }}"
                        alt="@lang('image')">
                    <div class="about-rating__content">
                        <h5 class="about-rating__title">
                            {{ __($aboutContent?->data_values?->review_text ?? '') }}
                        </h5>
                        <ul class="rating-list">
                            @php
                                echo rating($aboutContent?->data_values?->rating ?? '');
                            @endphp
                            <li class="rating-list__item">
                                <span class="rating-list__text">
                                    {{ __($aboutContent?->data_values?->review_number ?? '') }}
                                </span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="about-brand">
                    <div class="about-brand__left">
                        <h6 class="about-brand__title">
                            {{ __($aboutContent?->data_values?->brand_text ?? '') }}
                        </h6>
                    </div>
                    <div class="about-brand__right">
                        <div class="about-brand-slider">
                            @foreach ($aboutElement as $about)
                                <div class="about-brand-slider__slide">
                                    <div class="about-brand-slider__thumb">
                                        <img src="{{ frontendImage('about', $about?->data_values?->brand_image ?? '', '135x50') }}"
                                            alt="@lang('image')">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <a class="about-video lightbox-image" href="{{ $aboutContent?->data_values?->video_url ?? '' }}"
                    data-caption="">
                    <img class="about-video__thumb"
                        src="{{ frontendImage('about', $aboutContent?->data_values?->image ?? '', '700x530') }}"
                        alt="@lang('image')">

                    <span class="about-video__play" type="button">
                        <i class="las la-play"></i>
                    </span>
                </a>
            </div>
        </div>
    </div>
</section>
