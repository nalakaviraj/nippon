@props(['product'])

@if ($product->isGrouped() || $product->isVariable())
    <a {{ $attributes->merge(['class' => '']) }} href="{{ route('product.details', $product->slug) }}">
        @lang('View Details')
    </a>
@else
    <input type="hidden" class="quantityInput" name="quantity" value="1">
    <button type="button" {{ $attributes->merge(['class' => 'addProductToCart']) }} data-slug="{{ $product->slug }}">
        @lang('Add to Cart')
    </button>
@endif
