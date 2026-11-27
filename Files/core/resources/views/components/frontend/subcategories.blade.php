<ul class="category-mega-submenu">
    @foreach ($subcategory->allSubcategories as $childCategory)
        <li class="category-mega-submenu__item">
            <a href="{{ route('categories', $childCategory->slug) }}" class="category-mega-submenu__link">{{ __($childCategory->name) }}</a>
            @if ($childCategory->allSubcategories->count() > 0)
                <x-frontend.subcategories :subcategory="$childCategory" />
            @endif
        </li>
    @endforeach
</ul>
