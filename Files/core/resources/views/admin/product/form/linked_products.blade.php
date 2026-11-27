@include('admin.product.form.construct_alert')
@foreach ($segment->fields() as $field)
    {{ $field->render() }}
@endforeach

@push('script')
    <script>
        (function($) {
            "use strict";

            $('[name^="grouped_product_id"],[name^="up_sell_product_id"],[name^="cross_sell_product_id"]').select2({
                ajax: {
                    url: `{{ route('admin.product.search') }}`,
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data.items
                        };
                    },
                    cache: true
                },
                minimumInputLength: 1
            });

        })(jQuery);
    </script>
@endpush
