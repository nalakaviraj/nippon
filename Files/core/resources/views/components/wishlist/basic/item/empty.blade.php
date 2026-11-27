<div class="wishlist-empty custom--card text-center py-5">
    <div class="svg-wrapper mb-3">
        <svg width="120" height="120" fill="none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
            <path
                d="M12.001 4.529c2.349-2.532 6.164-2.533 8.515-.004 2.35 2.53 2.35 6.632 0 9.162l-7.426 8.006a1 1 0 0 1-1.478 0l-7.426-8.006c-2.35-2.53-2.35-6.632 0-9.162 2.35-2.53 6.166-2.528 8.515.004z"
                fill="hsl(var(--base))" stroke="hsl(var(--base))" stroke-width="1" />
        </svg>
    </div>
    <h4 class="wishlist-empty__title">@lang('Your wishlist is empty')</h4>
    <p class="wishlist-empty__desc">@lang('Tap the') <i class="las la-heart"></i>
        @lang('icon on a product to add it here')</p>
    <a href="{{ route('products') }}" class="btn btn--base btn--md mt-3">
        @lang('Browse Products')
    </a>
</div>
