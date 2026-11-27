@php
    $popularCategories = getContent('popular_categories.content', true);
    $categories = App\Models\Category::where('is_popular', Status::YES)
        ->orderBy('id', 'desc')
        ->withCount('products')
        ->take(6)
        ->get();
@endphp

<section class="popular-cat mt-60 mb-120">
    <div class="container">
        <div class="section-heading style-left">
            <span class="section-heading__tagline">
                {{ __($popularCategories?->data_values?->tag ?? '') }}
            </span>
            <div class="section-heading__inner">
                <h2 class="section-heading__title">
                    {{ __($popularCategories?->data_values?->title ?? '') }}
                </h2>
                <a class="section-heading__viewmore"
                    href="{{ url($popularCategories?->data_values?->button_url ?? '') }}">
                    {{ __($popularCategories?->data_values?->button ?? '') }}
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round"
                        class="lucide lucide-square-arrow-out-up-right-icon lucide-square-arrow-out-up-right">
                        <path d="M21 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h6"></path>
                        <path d="m21 3-9 9"></path>
                        <path d="M15 3h6v6"></path>
                    </svg>
                </a>
            </div>
        </div>
        <div class="row justify-content-center g-3">
            @foreach ($categories as $category)
                <div class="col-6 col-md-3 col-xl-2">
                    <a class="cat-card" href="{{ route('categories', $category->slug) }}">
                        <img class="cat-card__thumb"
                            src="{{ getImage(getFilePath('category') . '/' . $category?->image ?? '', getFileSize('category')) }}"
                            alt="@lang('image')">
                        <span class="cat-card__name">
                            {{ __($category->name ?? '') }}
                        </span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
