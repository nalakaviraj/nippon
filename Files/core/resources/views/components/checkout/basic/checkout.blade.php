@php
    $cartManager = app('ecommerce.engine')->cartManager;
    $cartItems = $cartManager->getItems();
    $grandTotal = 0;
    $shippingRates = $cartManager->shippingRates();
    $info = json_decode(json_encode(getIpInfo()), true);
    $mobileCode = @implode(',', $info['code'] ?? ['1']);
    $countries = json_decode(file_get_contents(resource_path('views/partials/country.json')));
@endphp

<!-- ==================== Checkout Start Here ==================== -->
<div class="my-120 cart">
    <div class="container">
        <div class="row gy-4">
            <div class="col-lg-7">
                <div class="card custom--card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">
                            @lang('Shopping Address')
                        </h5>
                    </div>
                    <div class="card-body">
                        <x-checkout.basic.shipping-form :shippingZones=$shippingZones :countries=$countries
                        :addresses=$addresses />
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card custom--card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">@lang('Your Cart')</h5>
                    </div>
                    <div class="card-body">
                        @if ($cartItems && count($cartItems))
                            <x-checkout.basic.cart-items :cartItems=$cartItems :grandTotal=$grandTotal
                                :cartManager=$cartManager />
                        @else
                            <x-checkout.basic.empty-cart />
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- ==================== Checkout End Here ==================== -->

@push('style-lib')
    <link rel="stylesheet" href="{{ asset('assets/global/css/select2.min.css') }}">
@endpush

@push('script-lib')
    <script src="{{ asset('assets/global/js/select2.min.js') }}"></script>
    <script>
        'use strict';
        (function($) {
            // Ensure showAmount is available globally (some templates may not provide it)
            if (typeof window.showAmount !== 'function') {
                window.showAmount = function(amount) {
                    const num = Number(amount) || 0;
                    const formatted = num.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
                    return "{{ gs('cur_sym') }}" + formatted;
                };
            }

            // fetch shipping rates
            $('[name=shipping_zone_id]').on('change', function() {
                const shippingZoneId = $(this).val();

                $('.shipping-charge-container').addClass('d-none')

                const url = "{{ route('cart.shipping_rates', ['zone' => '__ZONE__']) }}".replace('__ZONE__',
                    shippingZoneId);

                $.get(url, function(data) {
                    if (data.status == 'success' && data.data.view) {
                        const theView = data.data.view;
                        $('.render-shipping-zones').html(theView);
                    } else {
                        $('.render-shipping-zones').html('');
                    }
                });
            });

            $(document).on('change', '[name="shipping_rate_id"]', function() {
                if (!$(this).is(':checked')) return;

                const shippingCharge = parseFloat($(this).data('amount')) || 0;

                const $totalAmount = $('.total-container .amount');
                const baseAmount = parseFloat($totalAmount.data('base')) || parseFloat($totalAmount.text()
                    .replace(/[^0-9\.\-]/g, '')) || 0;

                if (shippingCharge > 0) {
                    $('.shipping-charge-container').removeClass('d-none').find('.amount').text(showAmount(
                        shippingCharge));
                    const newTotal = baseAmount + shippingCharge;
                    $totalAmount.text(showAmount(newTotal));
                    $totalAmount.data('amount', newTotal);
                } else {
                    $('.shipping-charge-container').addClass('d-none');
                    $totalAmount.text(showAmount(baseAmount));
                    $totalAmount.data('amount', baseAmount);
                }
            });

            @if ($mobileCode)
                $(`option[data-code={{ $mobileCode }}]`).attr('selected', '');
            @endif

            $('.select2').select2();

            $('select[name=country]').on('change', function() {
                const selected = $(this).find(':selected');

                $('input[name=mobile_code]').val(selected.data('mobile_code'));
                $('input[name=country_code]').val(selected.data('code'));
                $('.mobile-code').text('+' + selected.data('mobile_code'));
            });

            const selected = $('select[name=country] :selected');
            $('input[name=mobile_code]').val(selected.data('mobile_code'));
            $('input[name=country_code]').val(selected.data('code'));
            $('.mobile-code').text('+' + selected.data('mobile_code'));
        })(jQuery);
    </script>
@endpush
@push('style')
    <style>
        .checkout-wrapper {
            display: flex;
            gap: 48px;
        }

        .checkout .cart-wrapper__left {
            background-color: hsl(var(--white));
            padding: 24px;
            border-radius: 12px;
            flex-grow: 1;
        }

        .checkout .cart-wrapper__right {
            width: 555px !important;
            border: none;
            flex-shrink: 0;
        }

        @media screen and (max-width: 1399px) {
            .checkout .cart-wrapper__right {
                width: 400px !important;
            }
        }

        @media screen and (max-width: 1199px) {
            .checkout .cart-wrapper__right {
                width: 100% !important;
            }
        }

        .checkout .checkout-information {
            background-color: hsl(var(--white));
            padding: 24px;
            border-radius: 12px;
            width: 100%;
        }

        .shipping-method-wrapper {
            display: flex;
            margin-top: 20px;
            gap: 15px;
            flex-wrap: wrap;
        }

        @media screen and (max-width: 767px) {
            .shipping-method-wrapper {
                flex-direction: column;
            }
        }

        .shipping-method-wrapper .form--radio {
            position: relative;
            z-index: 1;
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
            padding: 0 !important;
        }

        @media screen and (max-width: 767px) {
            .shipping-method-wrapper .form--radio {
                width: 100%;
                max-width: 100%;
            }
        }

        .shipping-method-wrapper .form--radio .form-check-label {
            margin: 0;
            background-image: none !important;
            z-index: -1;
            border: 1px solid hsl(var(--border-color));
            color: hsl(var(--heading-color)) !important;
            border-radius: 8px;
            padding: 24px;
            width: 100%;
            position: relative;
            display: flex;
            flex-direction: column;
        }

        @media screen and (max-width: 767px) {
            .shipping-method-wrapper .form--radio .form-check-label {
                padding: 20px;
            }
        }

        @media screen and (max-width: 575px) {
            .shipping-method-wrapper .form--radio .form-check-label {
                padding: 16px;
            }
        }

        .shipping-method-wrapper .form--radio .form-check-label .icon {
            font-size: 20px;
            margin-bottom: 10px;
            line-height: 1;
        }

        .shipping-method-wrapper .form--radio .form-check-label .text {
            font-size: 16px;
            font-weight: 600;
        }

        .shipping-method-wrapper .form--radio .form-check-input {
            border: 2px solid hsl(var(--black)/.08);
            position: absolute;
            top: 20px;
            left: 45px;
            width: 24px;
            height: 24px;
        }

        @media screen and (max-width: 575px) {
            .shipping-method-wrapper .form--radio .form-check-input {
                left: 35px;
            }
        }

        .shipping-content {
            padding-left: 35px;
            display: flex;
            justify-content: space-between;
        }

        .shipping-method-wrapper .form--radio .form-check-input:checked {
            border-color: hsl(var(--base)) !important;
        }

        .shipping-method-wrapper .form--radio .form-check-input:checked::before {
            width: 13px;
            height: 13px;
        }

        .profile-category {
            margin-top: 24px;
            max-width: 470px;
        }

        .profile-category__title {
            color: hsl(var(--heading-color));
            font-weight: 600;
            margin-bottom: 10px;
            font-size: 14px;
        }

        .form-check-label:has(.form-check-input:checked) {
            border-color: hsl(var(--base)) !important;
            background: hsl(var(--base) / 0.06);
        }

        .checkout-product__wrapper {
            margin-bottom: 24px;
        }

        .checkout-product__item {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 16px;
            align-items: center;
        }

        .checkout-product__item:not(:last-child) {
            margin-bottom: 16px;
            padding-bottom: 16px;
            border-bottom: 1px solid hsl(var(--border-color));
        }

        .checkout-product__item__left {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .checkout-product__item__thumb {
            width: 90px;
            height: 60px;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid hsl(var(--border-color)/.5);
            padding: 5px;
        }

        .checkout-product__item__thumb img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .checkout-product__item__right {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .checkout-product__item__right .price {
            flex-shrink: 0;
        }

        .checkout-product__item__right .price small {
            font-size: 0.875rem;
            font-weight: 500;
            font-family: var(--body-font);
            color: hsl(var(--dark));
            display: inline-block;
        }

        @media (max-width: 1399px) {
            .checkout-product__item__right .price {
                font-size: 1rem;
            }
        }

        @media (max-width: 575px) {
            .checkout-product__item__right {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }

        .checkout-information__list {
            margin-bottom: 20px;
            font-size: 1rem;
        }

        .checkout-information__list li {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin-bottom: 15px;
        }

        .checkout-information__total {
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -ms-flex-wrap: wrap;
            flex-wrap: wrap;
            -webkit-box-pack: justify;
            -ms-flex-pack: justify;
            justify-content: space-between;
        }

        .checkout-information__total span {
            font-size: 1.25rem;
            font-weight: 600;
            color: hsl(var(--heading-color));
        }
    </style>
@endpush
