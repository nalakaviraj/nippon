@props(['image', 'variation' => null])

<div class="gallery-item" data-path="{{ $image }}">
    <img src="{{ getImage(getFilePath('product') . '/' . $image) }}" alt="image">
    <button type="button" class="gallery-item-remove"><i class="la la-times"></i></button>

    <input type="hidden" name="kept_var_images[]" value="{{ $image }}">

    @if($variation)
        <input
            type="hidden"
            name="kept_var_variants[{{ $variation->id }}][]"
            value="{{ $variation ? $image : null }}"
        />
    @endif
</div>
