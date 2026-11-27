@extends('Template::layouts.frontend')
@section('content')
    <section class="all-cat my-120">
        <div class="container">
            @foreach ($categories as $category)
                <div class="all-cat-card">
                    <div class="all-cat-card__header">
                        <div class="all-cat-card-info">
                            <img class="all-cat-card-info__thumb"
                                src="{{ getImage(getFilePath('category') . '/' . $category?->image ?? '', getFileSize('category')) }}"
                                alt="">
                            <div class="all-cat-card-info__content">
                                <h2 class="all-cat-card-info__title">
                                    {{ __($category?->name ?? '') }}
                                </h2>
                                <p class="all-cat-card-info__desc">
                                    {{ __($category?->description ?? '') }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="all-cat-card__body">
                        <div class="all-cat-block">
                            <div class="all-cat-block__body">
                                <div class="all-cat-block-slider">
                                    @foreach ($category->subcategories as $subcategory)
                                        <div class="all-cat-block-slider__slide">
                                            <a class="cat-card" href="{{ route('categories', $subcategory?->slug) }}">
                                                <img class="cat-card__thumb"
                                                    src="{{ getImage(getFilePath('category') . '/' . $subcategory?->image ?? '', getFileSize('category')) }}"
                                                    alt="@lang('image')">
                                                <span class="cat-card__name">
                                                    {{ __($subcategory?->name ?? '') }}
                                                </span>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
