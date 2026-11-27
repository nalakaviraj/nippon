@props(['rating', 'showCount' => false, 'in_review_tab' => false, 'in_filter' => false])
@php
    $maxStars = 5;
    $fullStars = floor($rating);
    $decimal = $rating - $fullStars;
    $halfStar = $decimal > 0.25 && $decimal <= 0.75 ? 1 : 0;
    $emptyStars = $maxStars - ($fullStars + $halfStar);
@endphp

@if ($in_review_tab)
    <label class="form-check-label" for="star-{{ $rating }}">
        <div class="ratings-number">
            <span>{{ showAmount($rating, currencyFormat: false) }}</span>
            @for ($i = 0; $i < $fullStars; $i++)
                <i class="fas fa-star"></i>
            @endfor
            @if ($halfStar)
                <i class="fas fa-star-half-alt"></i>
            @endif
            @for ($i = 0; $i < $emptyStars; $i++)
                <i class="far fa-star"></i>
            @endfor
        </div>
    </label>
@elseif($in_filter)
    <label class="form-check-label" for="star-{{ $rating }}">
        <span class="rating-list">
            @for ($i = 0; $i < $fullStars; $i++)
                <span class="rating-list__item rating-list__item-active">
                    <i class="fas fa-star"></i>
                </span>
            @endfor
            @for ($i = 0; $i < $emptyStars; $i++)
                <span class="rating-list__item rating-list__icon-disable">
                    <i class="fas fa-star"></i>
                </span>
            @endfor
            @if ($rating != 5)
                <span class="rating-list__item">
                    <span class="rating-list__text">@lang('and Up')</span>
                </span>
            @endif
        </span>
    </label>
@else
    <label class="form-check-label" for="star-{{ $rating }}">
        <span class="rating-list">
            @for ($i = 0; $i < $fullStars; $i++)
                <span class="rating-list__item"><i class="fas fa-star"></i></span>
            @endfor
            @if ($halfStar)
                <span class="rating-list__item"><i class="fas fa-star-half-alt"></i></span>
                <span>
            @endif
            @for ($i = 0; $i < $emptyStars; $i++)
                <span class="rating-list__item empty-start"><i class="far fa-star"></i></span>
            @endfor
            @if ($showCount)
                <span>
                    <span class="count">({{ getAmount($rating) }})</span>
                </span>
            @endif
        </span>
    </label>
@endif
