@php
    $pageBannerContent = getContent('page_banner.content', true);
@endphp
<section class="page-banner bg-img"
    data-background-image="{{ frontendImage('page_banner', $pageBannerContent?->data_values?->image ?? '', '1905x210') }}">
    <div class="container">
        <h3 class="page-banner__title">{{ $pageTitle }}</h3>
        <ul class="breadcrumb custom--breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('home') }}">
                    <i class="las la-home"></i>
                    @lang('Home')
                </a>
            </li>
            <li class="breadcrumb-item" aria-current="page">
                {{ $pageTitle }}
            </li>
        </ul>
    </div>
</section>
