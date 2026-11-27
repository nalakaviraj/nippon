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
            @if ($globalConfigs->header_position)
                $('[name={{ $name }}]').on('change', function() {
                    let checked = $(this).prop('checked');
                    if (checked) {
                        $('.shippingSegment').addClass('d-none');
                    } else {
                        $('.shippingSegment').removeClass('d-none');
                    }

                    if ($('#v-pills-shipping').hasClass('active show')) {
                        $('.segment-title').not(this).first().click();
                    }
                });
            @endif

            @if ($globalConfigs->tab_position)
                $(document).on('click', '.{{ $name }}', function() {
                    let checked = $(this).prop('checked');
                    let parentArea = $(this).closest('.accordion-collapse');
                    if (checked) {
                        parentArea.find('.variationShippingSegment').addClass('d-none');
                    } else {
                        parentArea.find('.variationShippingSegment').removeClass('d-none');
                    }

                    if (parentArea.find("[id^='Shipping-tab-pane-']").hasClass('active show')) {
                        parentArea.find('.nav-link').not(this).first().click();
                    }
                });
            @endif

        })(jQuery);
    </script>
@endpush
