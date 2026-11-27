@extends('Template::layouts.frontend')
@section('content')
    <section class="category-section my-120">
        <div class="container">
            <div class="section-header gap-2 flex-between">
                <h3 class="section-header__title">
                    {{ __($pageTitle) }}
                </h3>
            </div>
            <div class="row">
                @foreach ($categories as $category)
                <div class="col-xl-2 gy-4">
                    <div class="category-card">
                        <div class="category-card__thumb">
                            <img src="{{ getImage(getFilePath('category') . '/' . $category->image, getFileSize('category')) }}" alt="category">
                            <a class="category-card__explore" href="{{ route('categories', $category->slug) }}">@lang('Explore')</a>
                        </div>
                        <a href="{{ route('categories', $category->slug) }}" class="category-card__name">{{ __($category->name) }}</a>
                    </div>
                </div>
                @endforeach
            </div>

            @if ($categories->hasPages())
                {{ paginateLinks($categories) }}
            @endif
        </div>
    </section>
@endsection
