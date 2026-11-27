<div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
    <h6>@lang('Specifications')</h6>
    <button class="btn btn--primary addBtn" type="button"> <i class="las la-plus"></i> @lang('Add New')</button>
</div>
<div class="form-group row">
    <div class="col-md-12">

        <table class="table">
            <thead>
                <tr>
                    <th>@lang('Key')</th>
                    <th>@lang('Value')</th>
                    <th>@lang('Action')</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($product->specifications->key ?? [] as $index => $key)
                    <tr>
                        <td>
                            <input type="text" class="form-control" name="spec_key[]" placeholder="Key"
                                value="{{ $key }}">
                        </td>
                        <td>
                            <input type="text" class="form-control" name="spec_value[]" placeholder="Value"
                                value="{{ $product->specifications->value[$index] }}">
                        </td>
                        <td>
                            <button type="button" class="btn btn-outline-danger btn-sm deleteSpec">
                                <i class="las la-trash me-0"></i>
                            </button>
                        </td>
                    </tr>
                @endforeach

            </tbody>
        </table>
    </div>
</div>



@isset($segment)
    @foreach ($segment->fields($variation ?? null) as $field)
        @include('admin.product.form.construct_alert')
        {{ $field->render() }}
    @endforeach
@endisset


@pushOnce('script')
   <script>
       (function($) {
           "use strict";
           
           $('.addBtn').on('click', function () {
               $('tbody').append(`
                   <tr>
                        <td><input type="text" class="form-control" name="spec_key[]" placeholder="Key" value=""></td>
                        <td><input type="text" class="form-control" name="spec_value[]" placeholder="Value" value=""></td>
                        <td>
                            <button type="button" class="btn btn-outline-danger btn-sm deleteSpec"><i class="las la-trash me-0"></i></button>
                        </td>
                    </tr>
               `);
           });

           $(document).on('click', '.deleteSpec', function() {
               $(this).closest('tr').remove();
           });


       })(jQuery);
   </script>
@endPushOnce

