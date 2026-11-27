@php
    $ctaContent = getContent('cta.content', true);
@endphp

<section class="cta my-120">
    <div class="container">
        <div class="cta-wrap bg-img"
            data-background-image="{{ frontendImage('cta', $ctaContent?->data_values?->image ?? '', '1290x360') }}">
            <div class="row">
                <div class="col-lg-8">
                    <div class="cta-content">
                        @if (!empty($ctaContent?->data_values?->tag))
                            <span class="cta-content__tag">{{ __($ctaContent->data_values->tag) }}</span>
                        @endif

                        <h2 class="cta-content__title">
                            {{ $ctaContent?->data_values?->title ?? '' }}
                        </h2>

                        <p class="cta-content__desc">
                            {{ __($ctaContent?->data_values?->description ?? '') }}
                        </p>
                        <div class="cta-content__btns">
                            <a href="{{ $ctaContent?->data_values?->first_button_url ?? '' }}" class="btn btn--base">
                                {{ __($ctaContent?->data_values?->first_button_text ?? '') }}
                            </a>
                            <a href="{{ __($ctaContent?->data_values?->second_button_url ?? '') }}"
                                class="btn btn--white">
                                {{ __($ctaContent?->data_values?->second_button_text ?? '') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
