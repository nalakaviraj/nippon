@props(['id', 'images' => [], 'variation' => null, 'for', 'isSingle' => 0, 'inputName' => $inputName, 'forVariants' => false])

<div class="gallery-wrapper @if ($isSingle) single-image @endif">
    <div class="gallery-images" id="{{ $id }}">
        @if ($isSingle && $images)
            <x-media-uploader-gallery-item :image="$images" :variation="$variation" />
        @else
            @foreach ($images as $galleryImage)
                @if($galleryImage)
                <x-media-uploader-gallery-item :image="$galleryImage" :variation="$variation" />
                @endif
            @endforeach
        @endif

        @if (!$isSingle)
            <button type="button" class="mediaUploaderBtn multiple" data-preview_element_id="{{ $id }}"
                data-files_for="{{ $for }}" data-input_field_name="{{ $inputName }}">
                <i class="la la-plus"></i> <br> @lang('Upload')
            </button>
        @endif
    </div>

    @if ($isSingle)
        <button type="button" class="btn btn--dark mediaUploaderBtn" data-single_file="1"
            data-preview_element_id="{{ $id }}" data-files_for="{{ $for }}"
            data-input_field_name="{{ $inputName }}"><i class="la la-pencil m-0"></i></button>
    @endif

    @php
        if ($isSingle) {
            $name = 'single_upload';
        } else {
            $name = 'multiple_upload[]';
        }

        if($forVariants) {
            if($isSingle) {
                $name = 'variants_single';
            } else {
                $name = 'variants_multiple[]';
            }
        }
    @endphp

    <input
        type="file"
        class="d-none mediaUploaderInput"
        data-input-id="{{ $id }}"
        name="{{ $name }}"
        @if (!$isSingle) multiple @endif
        accept="image/*"
    />

</div>

@pushOnce('style')
    <style>
        .gallery-wrapper {
            border: 1px dashed #ebebeb;
            padding: 1rem;
            border-radius: 8px;
        }

        .gallery-wrapper.single-image {
            width: 200px;
            height: 200px;
            position: relative;
            padding: 1px;
            background-size: cover;
            background-position: center;
        }

        .gallery-wrapper.single-image .mediaUploaderBtn {
            position: absolute;
            bottom: -6px;
            right: -6px;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .gallery-wrapper.single-image .gallery-item {
            border: 0;
        }

        .gallery-images {
            display: grid;
            gap: 1rem;
            grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            height: 100%;
        }

        .gallery-item {
            border: 1px solid #ebebeb;
            border-radius: 5px;
            overflow: hidden;
            position: relative;
            aspect-ratio: 1 / 1;
        }

        .gallery-item-remove {
            position: absolute;
            right: 5px;
            top: 5px;
            background-color: #f7f7f7;
            color: #a0a0a0;
            border-radius: 50%;
            justify-content: center;
            align-items: center;
            height: 24px;
            width: 24px;
            font-size: 0.875rem;
            display: none;
        }

        .gallery-item:hover .gallery-item-remove {
            display: flex;
        }

        .gallery-item-remove:hover {
            background-color: #e7e7e7;
            transition: all 0.3ms ease-in-out;
        }
    </style>
@endPushOnce
