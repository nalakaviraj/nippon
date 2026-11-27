@php
    $testimonialContent = getContent('testimonial.content', true);
    $testimonialElement = getContent('testimonial.element', false, orderById: true);
@endphp


<section class="testimonial my-120">
    <div class="container">
        <div class="section-heading style-left">
            <span class="section-heading__tagline">
                {{ __($testimonialContent?->data_values?->title ?? '') }}
            </span>
            <div class="section-heading__inner">
                <h2 class="section-heading__title">
                    {{ __($testimonialContent?->data_values?->subtitle ?? '') }}
                </h2>
                <div class="testimonial-rating">
                    <div class="testimonial-rating__count">
                        {{ __($testimonialContent?->data_values?->rating_number ?? '0') }}
                    </div>
                    <div class="testimonial-rating__content">
                        <div class="rating-list">
                            @php
                                echo rating($testimonialContent?->data_values?->rating ?? '');
                            @endphp
                        </div>
                        <span class="testimonial-rating__label">
                            {{ __($testimonialContent?->data_values?->review_text ?? '') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="testimonial-slider">
            @foreach ($testimonialElement as $testimonial)
                <div class="testimonial-slider__slide">
                    <div class="testimonial-card">
                        <div class="testimonial-card__body">
                            <div class="rating-list">
                                @php
                                    echo rating($testimonial->data_values->rating ?? '');
                                @endphp
                            </div>
                            <p class="testimonial-card__desc">
                                {{ __($testimonial?->data_values?->review ?? '') }}
                            </p>
                        </div>
                        <div class="testimonial-card__footer">
                            <div class="testimonial-card-info">
                                <img class="testimonial-card-info__thumb"
                                    src="{{ frontendImage('testimonial', $testimonial?->data_values?->image ?? '', '60x60') }}"
                                    alt="">
                                <div class="testimonial-card-info__content">
                                    <h6 class="testimonial-card-info__name">
                                        {{ __($testimonial?->data_values?->name ?? '') }}
                                    </h6>
                                    <span class="testimonial-card-info__designation">
                                        {{ __($testimonial?->data_values?->designation ?? '') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
