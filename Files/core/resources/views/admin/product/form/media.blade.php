<div class="form-group row">
    <div class="col-md-2">
        <label>@lang('Main Image')</label>
    </div>
    <div class="col-md-10">
        @php
            if (isset($variation)) {
                $mainImage = $variation->main_image;
            } elseif (isset($product)) {
                $mainImage = $product->main_image;
            } else {
                $mainImage = null;
            }
        @endphp

        <x-media-uploader-input id="mainImage" for="product" isSingle="1" :forVariants="isset($for_variation)" :images="$mainImage" inputName="main_image_id" :variation="$variation ?? null" />
    </div>
</div>

<div class="form-group row">
    <div class="col-md-2">
        <label>@lang('Gallery Images')</label>
    </div>

    <div class="col-md-10">
        @php
            $galleryImages = isset($product) ? $product?->media()->notMain()->pluck('path') ?? [] : [];
            if (isset($variation)) {
                $galleryImages = $variation?->media()->notMain()->pluck('path') ?? [];
            }

        @endphp

        <x-media-uploader-input :variation="$variation ?? null" id="galleryImages" for="product" :images="$galleryImages" inputName="gallery_images" :forVariants="isset($for_variation)" />

        @if (Route::is('admin.products.edit') && $product->product_type == Status::PRODUCT_TYPE_VARIABLE)
            <button type="button" class="btn btn-sm btn--light mt-2 border" id="assignAttributeImagesBtn">@lang('Assign Images to Attribute')</button>
        @endif
    </div>
</div>

@isset($segment)
    @foreach ($segment->fields($variation ?? null) as $field)
        @include('admin.product.form.construct_alert')
        {{ $field->render() }}
    @endforeach
@endisset

@pushOnce('style')
    <link rel="stylesheet" href="{{ asset('assets/admin/css/media-uploader.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/admin/css/media-uploader.css') }}">
@endPushOnce

@pushOnce('script')
    <script src="{{ asset('assets/admin/js/image-uploader.min.js') }}"></script>
    <script>
        $(document).ready(function() {
            $(document).on('click', '.mediaUploaderBtn', function(e) {
                e.preventDefault();
                const $wrapper = $(this).closest('.gallery-wrapper');
                const $fileInput = $wrapper.find('.mediaUploaderInput');
                $fileInput.trigger('click');
            });

            $(document).on('change', '.mediaUploaderInput', function(e) {
                const files = this.files;
                const $input = $(this);
                const $wrapper = $input.closest('.gallery-wrapper');
                const $gallery = $wrapper.find('.gallery-images');
                const isSingle = $wrapper.hasClass('single-image');

                if (files.length) {
                    if (isSingle) {
                        $gallery.find('.gallery-item').remove();
                    }

                    Array.from(files).forEach(file => {
                        const reader = new FileReader();

                        reader.onload = function(e) {
                            const imageUrl = e.target.result;

                            const imagePreview = `
                            <div class="gallery-item">
                                <img src="${imageUrl}" alt="Preview" style="width: 100%; height: 100%; object-fit: cover;">
                                <span class="gallery-item-remove">&times;</span>
                            </div>
                        `;

                            if (isSingle) {
                                $gallery.html(imagePreview); // Replace content
                            } else {
                                $gallery.prepend(imagePreview);
                            }
                        };

                        reader.readAsDataURL(file);
                    });
                }
            });

            $(document).on('click', '.gallery-item-remove', function() {
                const $wrapper = $(this).closest('.gallery-wrapper');
                $(this).closest('.gallery-item').remove();
                // updateGalleryInput($wrapper);
            });
        });
    </script>
@endPushOnce
