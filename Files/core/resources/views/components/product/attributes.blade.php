@props(['product'])

@if ($product->attributes->count())
    <div class="product-details-attr__wrapper">
        @foreach ($product->attributes as $attribute)
            @php
                $prodAttr = $attribute->productAttributes()->where('product_id', $product->id)->first();
            @endphp

            @if ($prodAttr && $prodAttr->is_visible)
                <div class="product-details-attr">
                    <div class="product-details-attr__header">
                        <span class="product-details-attr__label">{{ __($attribute->name) }}</span>
                    </div>
                    <div class="product-details-attr__body {{ $attribute->control_type }}" data-attribute-id="{{ $attribute->id }}">
                        <input type="hidden" name="attribute_values[{{ $attribute->id }}]" value="{{ $attribute->values->firstWhere('is_pre_selected', true)?->id }}" />
                        @if ($attribute->control_type === 'radio')
                            <ul class="product-details-attr-grid">
                                @foreach ($attribute->values as $value)
                                    <li class="product-details-attr-grid__item">
                                        <label class="product-details-attr-item" for="size{{ $value->id }}">
                                            <input class="visually-hidden attribute-selector" type="radio"
                                                name="attribute_values[{{ $attribute->id }}]"
                                                id="size{{ $value->id }}" value="{{ $value->id }}"
                                                @checked($value->is_pre_selected)>
                                            <span class="product-details-attr-item__input"></span>
                                            <span class="product-details-attr-item__name" >
                                                {{ $value->name }}
                                            </span>
                                        </label>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <ul class="product-details-attr-grid">
                                @foreach ($attribute->values as $value)
                                    @continue($attribute->control_type === 'dropdown')
                                    <li class="product-details-attr-grid__item">
                                        <x-product.control-type :attribute="$attribute" :value="$value" :is-sel="$value->is_pre_selected ? 'selected' : ''" />
                                    </li>
                                @endforeach
                            </ul>

                            @if ($attribute->control_type === 'dropdown')
                                <x-product.control-type :attribute="$attribute" />
                            @endif
                        @endif
                    </div>
                </div>
            @endif
        @endforeach
    </div>
@endif

@push('style')
    <style>
        .details-attribute-title {
            font-weight: 600;
            color: hsl(var(--heading-color));
            margin-bottom: 0px;
            display: block; 
            font-size: 0.938rem !important;
            white-space: nowrap
        }

        .form--control.attribute-selector {
            font-size: 14px;
            padding: 8px 10px;
            width: auto;
            padding-right: 38px;
        }
    </style>
@endpush
