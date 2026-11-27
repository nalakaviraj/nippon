<!doctype html>
<html lang="{{ config('app.locale') }}" itemscope itemtype="http://schema.org/WebPage">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title> {{ gs()->siteName(__($pageTitle)) }}</title>
    <link rel="shortcut icon" href="{{ siteFavicon() }}">
    @include('partials.seo')
    <!-- Bootstrap CSS -->
    <link href="{{ asset('assets/global/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/global/css/all.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/global/css/line-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset(activeTemplate(true) . 'css/jquery-ui.css') }}">
    <link rel="stylesheet" href="{{ asset(activeTemplate(true) . 'css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset(activeTemplate(true) . 'css/jquery.fancybox.min.css') }}">
    <link rel="stylesheet" href="{{ asset(activeTemplate(true) . 'css/slick.css') }}">

    @stack('style-lib')

    <link rel="stylesheet" href="{{ asset(activeTemplate(true) . 'css/main.css') }}">
    <link rel="stylesheet" href="{{ asset(activeTemplate(true) . 'css/custom.css') }}">

    @stack('style')

    <link rel="stylesheet"
        href="{{ asset(activeTemplate(true) . 'css/color.php') }}?color={{ gs('base_color') }}&secondColor={{ gs('secondary_color') }}">

</head>
@php echo loadExtension('google-analytics') @endphp

<body>
    @stack('fbComment')

    <!--==================== Preloader Start ====================-->
    <div class="preloader">
        <div class="loader">
            <svg viewBox="0 0 100 100">
                <defs>
                <filter id="preloaderShadow">
                    <fedropshadow
                    flood-color="#000"
                    stdDeviation="1.5"
                    dy="0"
                    dx="0"
                    ></fedropshadow>
                </filter>
                </defs>
                <circle
                r="45"
                cy="50"
                cx="50"
                id="spinner"
                ></circle>
            </svg>
        </div>
    </div>
    <!--==================== Preloader End ====================-->

    <!--==================== Overlay Start ====================-->
    <div class="body-overlay"></div>
    <!--==================== Overlay End ====================-->

    <!--==================== Sidebar Overlay End ====================-->
    <div class="sidebar-overlay"></div>
    <!--==================== Sidebar Overlay End ====================-->

    <!--==================== Sidebar Overlay End ====================-->
    <div class="body-overlay"></div>
    <!--==================== Sidebar Overlay End ====================-->

    <!-- ==================== Scroll to Top End Here ==================== -->
    <a class="scroll-top"><i class="fas fa-angle-double-up"></i></a>
    <!-- ==================== Scroll to Top End Here ==================== -->

    @yield('panel')

    @php
        $cookie = App\Models\Frontend::where('data_keys', 'cookie.data')->first();
    @endphp
    @if ($cookie->data_values->status == Status::ENABLE && !\Cookie::get('gdpr_cookie'))
        <!-- cookies dark version start -->
        <div class="cookies-card text-center hide">
            <div class="cookies-card__icon bg--base">
                <i class="las la-cookie-bite"></i>
            </div>
            <p class="mt-4 cookies-card__content">{{ $cookie->data_values->short_desc }}
                <a href="{{ route('cookie.policy') }}" target="_blank" class="text--base">@lang('learn more')</a>
            </p>
            <div class="cookies-card__btn mt-4">
                <a href="javascript:void(0)" class="btn btn--base w-100 policy">@lang('Allow')</a>
            </div>
        </div>
        <!-- cookies dark version end -->
    @endif

    @stack('modal')

    <script src="{{ asset('assets/global/js/jquery-3.7.1.min.js') }}"></script>
    <script src="{{ asset('assets/global/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/global/js/pubsub.min.js') }}"></script>

    <script src="{{ asset(activeTemplate(true) . 'js/jquery.fancybox.js') }}"></script>
    <script src="{{ asset(activeTemplate(true) . 'js/select2.min.js') }}"></script>
    <script src="{{ asset(activeTemplate(true) . 'js/jquery-ui.js') }}"></script>
    <script src="{{ asset(activeTemplate(true) . 'js/slick.min.js') }}"></script>


    <script src="{{ asset(activeTemplate(true) . 'js/main.js') }}"></script>

    @stack('script-lib')

    @php echo loadExtension('tawk-chat') @endphp

    @include('partials.notify')

    @if (gs('pn'))
        @include('partials.push_script')
    @endif

    @push('style')
        <style>
            .cookies-card__content {
                color: #1c1c1c;
            }
        </style>
    @endpush

    @stack('script')

    <script>
        (function($) {
            "use strict";

            $('.langChange').on('click', function() {
                var code = $(this).data('value');
                window.location.href = "{{ route('lang', ':code') }}".replace(':code', code);
            });

            var inputElements = $('[type=text],[type=password],select,textarea');

            $.each(inputElements, function(index, element) {
                element = $(element);
                const name = element.attr('name');
                element.closest('.form-group, .form--group, [class^="col-"], [class*=" col-"]')
                    .find('label')
                    .attr('for', name);
                element.attr('id', element.attr('name'));
            });

            $.each($('input:not([type=checkbox]):not([type=hidden]), select, textarea'), function(i, element) {
                if (element.hasAttribute('required')) {
                    $(element)
                        .closest('.form-group, .form--group, [class^="col-"], [class*=" col-"]')
                        .find('label')
                        .addClass('required');
                }
            });


            $('.policy').on('click', function() {
                $.get('{{ route('cookie.accept') }}', function(response) {
                    $('.cookies-card').addClass('d-none');
                });
            });

            let disableSubmission = false;
            $('.disableSubmission').on('submit', function(e) {
                if (disableSubmission) {
                    e.preventDefault()
                } else {
                    disableSubmission = true;
                }
            });

            Array.from(document.querySelectorAll('table')).forEach(table => {
                let heading = table.querySelectorAll('thead tr th');

                Array.from(table.querySelectorAll('tbody tr')).forEach(row => {
                    Array.from(row.querySelectorAll('td')).forEach((colum, i) => {
                        if (heading[i]) {
                            colum.setAttribute('data-label', heading[i].innerText.trim());
                        }
                    });
                });
            });

            setTimeout(function() {
                $('.cookies-card').removeClass('hide')
            }, 2000);

            // e-commerce related actions
            $(document).on('click', '.addProductToCart', function() {
                const productSlug = $(this).data('slug');
                const button = $(this);
                const closestForm = button.closest('form');
                const quantityInput = closestForm.find('.quantityInput').first();
                let quantity = Number(quantityInput.val());

                if (!quantity || quantity < 1) {
                    quantity = 1;
                }

                const single = quantity > 1 ? false : true;

                const url = "{{ route('product.to_cart', ':slug') }}".replace(':slug', productSlug);

                $.ajax({
                    method: 'POST',
                    url,
                    data: {
                        '_token': "{{ csrf_token() }}",
                        quantity: quantity,
                        single: single
                    },
                    success: function(data) {

                        if (data?.redirect_url) {
                            window.location.href = data?.redirect_url;
                        } else {
                            $.each(data, function(key, res) {
                                notify(res.status, res.message);
                                PubSub.publish('addedToCart', res);
                                PubSub.publish('cartCountChanged', res.cart_count);
                            });
                        }
                    },
                });
            });

            $(document).on('click', '.removeCartItem', function() {
                const itemId = $(this).data('id');
                $.ajax({
                    url: "{{ route('product.remove_cart') }}",
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: itemId
                    },
                    success: function(res) {
                        notify(res.status, res.message);
                        PubSub.publish('removeFromCart', {
                            itemId: itemId,
                            response: res
                        });

                        PubSub.publish('cartCountChanged', res.data.cart_count);
                    }
                });
            });

            $(document).on("click", ".productQtyIncrement", function() {
                const qtyValue = $(this).closest(".product-qty").find(".product-qty__value");
                let oldValue = parseFloat(qtyValue.val()) || 0;
                const maxAttr = qtyValue.attr("max");
                const maxValue = maxAttr !== undefined && maxAttr !== "" ? parseFloat(maxAttr) : null;
                let newVal = oldValue + 1;
                if (maxValue !== null && !isNaN(maxValue)) {
                    newVal = Math.min(newVal, maxValue);
                }
                if (newVal !== oldValue) {
                    qtyValue.val(newVal).trigger("change");
                }
            });

            // Event delegation for decrement button
            $(document).on("click", ".productQtyDecrement", function() {
                const qtyValue = $(this).closest(".product-qty").find(".product-qty__value");
                const minValue = Number(qtyValue.attr("min")) || 1;
                let oldValue = parseFloat(qtyValue.val()) || minValue;
                let newVal = oldValue - 1;
                if (newVal < minValue) newVal = minValue;
                if (newVal !== oldValue) {
                    qtyValue.val(newVal).trigger("change");
                }
            });
        })(jQuery);
    </script>
</body>

</html>
