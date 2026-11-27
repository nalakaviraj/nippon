@props(['product'])

<button data-product-slug="{{ $product->slug }}" class="quick-view-btn btn btn--base">
    <i class="las la-eye"></i>
</button>

@pushOnce('script')
    <script>
        'use strict';
        (function($) {
            $('.quick-view-btn').on('click', function() {
                const productSlug = $(this).data('product-slug');
                const variationId = $(this).data('variation-id') ?? null;

                const url = "{{ route('product.quick_view', ':slug') }}".replace(':slug', productSlug);

                $.get(url, function(data) {
                    if(data.status == 'success') {
                        const modal = $('#quickViewModal');
                        modal.find('.render').html(data.data.view)
                        modal.modal('show');
                    }
                });
            });
        })(jQuery);
    </script>
@endPushOnce
