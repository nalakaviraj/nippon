@extends('Template::layouts.frontend')
@section('content')
    @php
        $brandContent = getContent('brand.content', true);
    @endphp

    <section class="brand style-two my-120">
        <div class="container">
            <div class="section-heading">
                <span class="section-heading__tagline">
                    {{ __($brandContent?->data_values?->page_tag ?? '') }}
                </span>
                <h2 class="section-heading__title">
                    {{ __($brandContent?->data_values?->page_title ?? '') }}
                </h2>
            </div>
            <div class="row gy-4">
                @foreach ($brands as $brand)
                    <div class="col-xl-2 col-md-3 col-4">
                        <a class="brand-item" href="{{ route('brands', $brand->slug) }}">
                            <div class="brand-item__logo">
                                <img src="{{ getImage(getFilePath('brand') . '/' . $brand?->logo ?? '', getFileSize('brand')) }}"
                                    alt="@lang('brand image')">
                            </div>
                            <span class="brand-item__name">
                                {{ __($brand?->name ?? '') }}
                            </span>
                        </a>
                    </div>
                @endforeach
            </div>
            @if ($brands->hasPages())
                {{ paginateLinks($brands) }}
            @endif
        </div>
    </section>
@endsection
