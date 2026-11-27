@props(['is_tab' => false, 'product'])

@php
    $avgRating = round($product->reviews()->approved()->avg('rating') ?? 0, 1);
    $totalReview = $product->reviews()->approved()->count();

    $fullStars = floor($avgRating);
    $halfStar = $avgRating - $fullStars >= 0.5;
    $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
@endphp

@if ($is_tab)

    <div class="reviews-box">
        <h3>@lang('Reviews')</h3>
        <h6>@lang('Ratings')</h6>

        <div class="ratings-number">
            <span>{{ $avgRating }}</span>

            {{-- full stars --}}
            @for ($i = 0; $i < $fullStars; $i++)
                <i class="fa-solid fa-star"></i>
            @endfor

            {{-- half star --}}
            @if ($halfStar)
                <i class="fa-solid fa-star-half-stroke"></i>
            @endif

            {{-- empty stars --}}
            @for ($i = 0; $i < $emptyStars; $i++)
                <i class="fa-regular fa-star"></i>
            @endfor
        </div>

        <p>@lang('from') {{ $totalReview }} @lang('reviews')</p>
    </div>
@else
    <ul class="rating-list">
        {{-- full stars --}}
        @for ($i = 0; $i < $fullStars; $i++)
            <li class="rating-list__item">
                <i class="las la-star"></i>
            </li>
        @endfor

        {{-- half star --}}
        @if ($halfStar)
            <li class="rating-list__item">
                <i class="las la-star-half-stroke"></i>
            </li>
        @endif

        {{-- empty stars --}}
        @for ($i = 0; $i < $emptyStars; $i++)
            <li class="rating-list__item">
                <i class="lar la-star"></i>
            </li>
        @endfor
        <li class="rating-list__item">
            <span class="rating-list__text">
                ({{ $totalReview }})
            </span>
        </li>
    </ul>
@endif
