@if (!blank($item['variations']))
    @foreach ($item['variations'] as $attr => $val)
        <div class="cart-list-item__info"><strong>{{ $attr }}:</strong> {{ $val }}</div>
    @endforeach
@else
    <div class="cart-list-item__info">
        @if($item['product']?->categories()->active()->first()?->name)
            <a href="{{ route('categories',$item['product']?->categories()->active()->first()?->slug) }}">{{__($item['product']?->categories()->active()->first()?->name)}}</a>
        @else
            {{ __('Uncategorized') }}
        @endif
    </div>
@endif
