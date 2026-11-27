@props(['attribute', 'value', 'isSel' => ''])

@switch($attribute->control_type)
    @case('color')
        <span data-value="{{ $value->id }}" class="product-details__color-box attribute-selector {{ $isSel }}"
            title="{{ $value->name }}" style="--color: {{ $value->color_code }};"></span>
    @break

    @case('color_text')
        <span data-value="{{ $value->id }}" class="product-details__color-box-wrapper product-details__color-text-box attribute-selector {{ $isSel }}" style="cursor:pointer;">
            <span class="product-details__color-box {{ $isSel }}" style="--color: {{ $value->color_code }};">
            </span>
            <span class="title">{{ $value->name }}</span>
        </span>
    @break

    @case('image')
        <img data-value="{{ $value->id }}" class="product-details__image-box attribute-selector {{ $isSel }}"
            src="{{ getImage(getFilePath('productAttribute') . '/' . $value->image, getFileSize('productAttribute')) }}"
            alt="{{ $value->name }}" />
    @break

    @case('image_text')
        <span data-value="{{ $value->id }}" class="product-details__image-text-box attribute-selector {{ $isSel }}">
            <img class="img"
                src="{{ getImage(getFilePath('productAttribute') . '/' . $value->image, getFileSize('productAttribute')) }}"
                alt="{{ $value->name }}" />
            <span class="title">{{ $value->name }}</span>
        </span>
    @break

    @case('radio')
        <div class="size-box">
            <ul class="size-list">
                <li>
                    <div class="check-box">
                        <input class="check attribute-selector" type="radio" name="attribute_values[{{ $attribute->id }}]"
                            id="size{{ $value->id }}" value="{{ $value->id }}" @checked($value->is_pre_selected)>

                        <label for="size{{ $value->id }}">
                            {{ $value->name }}
                        </label>
                    </div>
                </li>
            </ul>
        </div>
    @break

    @case('dropdown')
        <select name="attribute_values[{{ $attribute->id }}]" class="w-100 form--select form-select attribute-selector">
            @foreach ($attribute->values as $v)
                <option @selected($v->is_pre_selected) value="{{ $v->id }}">
                    {{ $v->name }}
                </option>
            @endforeach
        </select>
    @break
@endswitch
