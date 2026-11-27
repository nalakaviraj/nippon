@php
    $name = $gConfig->name;
@endphp

<div class="form-group d-inline">
    <label for="{{ $name }}">{{ $gConfig->label }}</label>
    @if ($gConfig->type == 'checkbox')
        <input type="checkbox" name="{{ $name }}" class="{{ $name }}">
    @endif
</div>


@push('script')
    <script>
        (function($) {
            "use strict";
            // $('[name={{ $name }}]').on('change', function() {
            //     let checked = $(this).prop('checked');
            //     let downloadableFileDiv = $('div[data-field-name="downloadable_file\\[\\]-field"]');

            //     if (checked) {
            //         downloadableFileDiv.removeClass('d-none');
            //     } else {
            //         downloadableFileDiv.addClass('d-none');
            //     }
            // });

            $(document).on('click', '.{{ $name }}', function() {
                let checked = $(this).prop('checked');
                let downloadableFileDiv = $('div[data-field-name="downloadable_file\\[\\]-field"]');

                @if ($globalConfigs->tab_position)
                    let parentArea = $(this).closest('.accordion-collapse');
                    downloadableFileDiv = parentArea.find(downloadableFileDiv);
                @endif

                if (checked) {
                    downloadableFileDiv.removeClass('d-none');
                } else {
                    downloadableFileDiv.addClass('d-none');
                }
            });
            
            // @if ($globalConfigs->header_position)
            //     $('[name={{ $name }}]').on('change', function() {
            //         let checked = $(this).prop('checked');
            //         let downloadableFileDiv = $('div[data-field-name="downloadable_file\\[\\]-field"]');

            //         if (checked) {
            //             downloadableFileDiv.removeClass('d-none');
            //         } else {
            //             downloadableFileDiv.addClass('d-none');
            //         }
            //     });
            // @endif

            // @if ($globalConfigs->tab_position)
            //     $(document).on('click', '.{{ $name }}', function() {
            //         let checked = $(this).prop('checked');
            //         let downloadableFileDiv = $('div[data-field-name="downloadable_file\\[\\]-field"]');

            //         let parentArea = $(this).closest('.accordion-collapse');
            //         if (checked) {
            //             parentArea.find(downloadableFileDiv).removeClass('d-none');
            //         } else {
            //             parentArea.find(downloadableFileDiv).addClass('d-none');
            //         }
            //     });
            // @endif


        })(jQuery);
    </script>
@endpush
