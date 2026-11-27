@extends('admin.layouts.app')
@section('panel')
    <div class="row">
        @foreach ($productTypes as $key => $productType)
            <div class="col-xxl-2 col-xl-3 col-lg-4 col-md-3 col-sm-6">
                <a href="{{ route('admin.product.create', ['type' => $key]) }}">
                    <div class="notification-via {{ $type == $key ? 'active' : '' }} mb-4">
                        <span class="active-badge"> <i class="las la-check"></i> </span>
                        <div class="send-via-method">
                            @php echo $productType->typeIcon() @endphp
                            <h5>{{ __($productType->title) }}</h5>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
        <form class="product-create-form" action="{{ route('admin.product.store', $product?->id ?? null) }}" data-update="{{ ($product?->id ?? false) ? true : false }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="type" value="{{ $product->product_type ?? (request()->type ?? 'simple') }}">
            <input type="hidden" name="redirect_tab" value="">

            <div class="alert alert-danger d-none">
                <ul class="p-4 ms-3"></ul>
            </div>
            @foreach ($productForms as $productForm)
            @include($productForm['view'], $productForm['variables'])
            @endforeach
        </form>
    </div>
@endsection

@push('script')
    <script>
        (function ($) {
            const ProductCreate = {
                init: function () {
                    this.ajaxSubmit($('.product-create-form'));
                    this.bindCtrlS($('.product-create-form'));
                },

                ajaxSubmit: function ($forms) {
                    if (!$forms.length) return;

                    $forms.each(function () {
                        const $form = $(this);

                        $form.on("submit", function (e) {
                            e.preventDefault();
                            let isUpdate = $(this).data('update');

                            $('textarea.nicEdit').each(function () {
                                var id_nic = $(this).attr('id');
                                var nic = nicEditors.findEditor(id_nic);
                                if (nic) nic.saveContent();
                            });

                            const nativeForm = this;

                            if (!(nativeForm instanceof HTMLFormElement)) {
                                console.error("Element is not a valid form", nativeForm);
                                return;
                            }

                            const enctype = $form.attr("enctype");
                            const isMultipart = enctype === "multipart/form-data";
                            
                            const formData = isMultipart
                            ? new FormData(nativeForm)
                            : $form.serialize();
                            
                            const options = {
                                url: $form.attr("action") || '{{ route('admin.product.store') }}',
                                method: $form.attr("method") || "POST",
                                data: formData,
                            };

                            if (isMultipart) {
                                options.processData = false;
                                options.contentType = false;
                            }

                            const button = $form.find("button[type='submit']");
                            const width  = button.outerWidth();
                            const html   = button.html();

                            $.ajax({
                                ...options,
                                beforeSend: function () {
                                    button.attr('disabled', true).css("min-width", width).html(`
                                        <div class="spinner-border spinner-border-sm text-white" role="status">
                                            <span class="visually-hidden">Loading...</span>
                                        </div>
                                    `);
                                },
                                success: function (response) {
                                    if(response.status == 'success') {
                                        notify('success', response.message);
                                    } else {
                                        notify('error', response.message.error);
                                    }

                                    if (response?.data?.redirect_url && !isUpdate) {
                                        window.location.href = response?.data?.redirect_url;
                                    }else{
                                        window.location.reload();
                                    }

                                    if (response.reset_form) {
                                        $form[0]?.reset();
                                    }
                                },
                                error: function (xhr) {
                                    $('.alert-danger').removeClass('d-none').addClass('d-block').find('ul').empty();

                                    if (xhr.responseJSON && xhr.responseJSON.errors) {

                                        Object.entries(xhr.responseJSON.errors).forEach(([key, msgs]) => {
                                            msgs.forEach(msg => {
                                                $('.alert-danger ul').append(`<li class="my-2">${msg}</li>`);
                                            });
                                        });
                                    } else {
                                        notify('error', "Something went wrong!");
                                    }
                                },
                                complete: function () {
                                    button.removeAttr('disabled').html(html);
                                },
                            });
                        });
                    });
                },

                bindCtrlS: function ($forms) {
                    $(document).on('keydown', function (e) {
                        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                            e.preventDefault();
                            $forms.first().trigger('submit');
                        }
                    });
                }
            };

            // Fire it up
            ProductCreate.init();
        })(jQuery);
    </script>
@endpush

@push('style')
    <style>
        .segment-nav {
            width: 320px;
            background-color: rgb(0 0 0 / 3%);
            border: 1px solid rgb(0 0 0 / 5%);
            border-radius: 6px;
            overflow: hidden;
        }

        .segment-content {
            flex: 1;
        }

        .segment-nav .nav-link.active {
            background-color: rgb(0 0 0 / 5%);
        }

        .segment-nav .nav-link {
            text-align: left;
            padding: 10px 15px;
            color: rgb(0 0 0 / 75%);
            font-size: 0.875rem;
            background-color: transparent;
            border-bottom: 1px solid rgb(0 0 0 / 5%);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .segment-title {
            color: inherit;
        }

        .segment-nav .nav-link .segment-icon {
            font-size: 0.75rem;
            color: inherit;
        }

        .segment-nav .nav-link:not(:last-child) {
            border-bottom: 1px solid rgb(0 0 0 / 5%);
        }

        .form-group--inner {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .form-group--inner label {
            width: 200px;
            flex-shrink: 0;
            font-size: 0.8rem;
            color: rgb(0 0 0 / 70%);
        }

        .form-group--inner>* {
            width: calc(100% - 200px);
        }

        @media (max-width: 1199px) {
            .segment-nav {
                width: 220px;
            }

            .form-group--inner {
                gap: 16px;
            }

            .form-group--inner label {
                width: 160px;
                font-size: 0.75rem;
            }

            .form-group--inner>* {
                width: calc(100% - 160px);
            }
        }

        @media (max-width: 767px) {
            .form-group--inner {
                flex-direction: column;
                align-items: flex-start;
                gap: 4px;
            }

            .form-group--inner label,
            .form-group--inner>* {
                width: 100%;
            }

            .segment-nav {
                width: 200px;
            }
        }

        @media (max-width: 575px) {

            .segment-nav {
                width: max-content;
                border-radius: 4px;
            }

            .segment-title {
                display: none;
            }
        }

        .dropdown-menu-right{
            z-index: 99999999;
        }

    </style>
@endpush
