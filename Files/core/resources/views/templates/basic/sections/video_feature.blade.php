@php
    $videoContent = getContent('video_feature.content', true);
@endphp

<section class="video-feat my-120">
    <div class="container">
        <a class="video-feat-card lightbox-image" href="{{ $videoContent?->data_values?->video_link ?? '#' }}"
            data-fancybox="gallery">
            <img class="video-feat-card__thumb"
                src="{{ frontendImage('video_feature', $videoContent?->data_values?->image ?? '', '1295x330') }}"
                alt="@lang('image')">
            <span class="video-feat-card__play">
                <i class="las la-play"></i>
            </span>
        </a>
    </div>
</section>
