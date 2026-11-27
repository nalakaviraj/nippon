<div class="empty-message">
    <div class="empty-message-icon">
        <img src="{{ asset('assets/images/empty_cart.png') }}" alt="img">
    </div>
    <p class="empty-message-text">
        @lang('No items found')
    </p>
    <a href="{{ route('products')}}" class="btn btn-outline--base btn--sm mt-3">@lang('View Products')</a>
</div>
