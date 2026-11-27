@props([
    'categories' => [],
])

@if (count($categories))
    <li class="product-details-info__item">
        <span class="label">@lang('Category')</span>
        <span class="value">{{ $categories->pluck('name')->map(fn($n) => __($n))->implode(', ') }}</span>
    </li>
@endif
