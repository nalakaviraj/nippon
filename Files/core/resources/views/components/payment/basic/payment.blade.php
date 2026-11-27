<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            @php
                $summary = app('ecommerce.engine')->cartManager->getCartSummary();
                $amount = $summary->payable;
                $hasCod = gs('has_cod');
            @endphp
            <div class="card custom--card">
                <div class="card-body">
                    <form action="{{ route('checkout.payment.insert') }}" method="post" class="deposit-form">
                        @csrf
                        <input type="hidden" name="currency">
                        <div class="gateway-card">
                            <div class="row justify-content-center gy-sm-4 gy-3">
                                <div class="col-lg-6">
                                    @if ($hasCod)
                                        <div class="mb-3 cod-card">
                                            <h5 class="flex-grow-1">
                                                <label for="cod" class="flex-align gap-2 cursor-pointer">
                                                    <svg class="cod-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                                        <path d="M2 7a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v2h-2a3 3 0 0 0-3 3v0a3 3 0 0 0 3 3h2v2a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V7z" />
                                                        <circle cx="12" cy="12" r="2" />
                                                    </svg>
                                                    @lang('Cash on Delivery')
                                                </label>
                                            </h5>
                                            <div class="form--check">
                                                <input class="checkbox form-check-input" type="checkbox" name="cod" id="cod">
                                            </div>
                                        </div>
                                    @endif
                                    <div class="payment-system-list is-scrollable gateway-option-list">
                                        @foreach ($gatewayCurrency as $data)
                                            <label for="{{ titleToKey($data->name) }}" class="payment-item @if ($loop->index > 4) d-none @endif gateway-option">
                                                <div class="payment-item__info">
                                                    <span class="payment-item__check"></span>
                                                    <span class="payment-item__name">{{ __($data->name) }}</span>
                                                </div>
                                                <div class="payment-item__thumb">
                                                    <img class="payment-item__thumb-img" src="{{ getImage(getFilePath('gateway') . '/' . $data->method->image) }}" alt="@lang('payment-thumb')">
                                                </div>

                                                <input class="payment-item__radio gateway-input" id="{{ titleToKey($data->name) }}" hidden data-gateway='@php echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); @endphp' type="radio" name="gateway" value="{{ $data->method_code }}" @checked(old('gateway', $loop->first) == $data->method_code) data-min-amount="{{ showAmount($data->min_amount) }}" data-max-amount="{{ showAmount($data->max_amount) }}">

                                            </label>
                                        @endforeach
                                        @if ($gatewayCurrency->count() > 4)
                                            <button type="button" class="payment-item__btn more-gateway-option">
                                                <p class="payment-item__btn-text">@lang('Show All Payment Options')</p>
                                                <span class="payment-item__btn__icon"><i class="fas fa-chevron-down"></i></span>
                                            </button>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="payment-system-list">
                                        <div class="deposit-info border-bottom pb-2">
                                            <div class="deposit-info__title">
                                                <p class="text mb-0">@lang('Amount')</p>
                                            </div>
                                            <div class="deposit-info__input">
                                                <div class="text-end">
                                                    <span class="deposit-info__input-group-text">{{ showAmount($amount) }}</span>
                                                    <input type="hidden" name="amount" class="amount" value="{{ $amount }}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="deposit-info gateway-details @if ($hasCod) d-none @endif">
                                            <div class="deposit-info__title">
                                                <p class="text has-icon"> @lang('Limit')
                                                    <span></span>
                                                </p>
                                            </div>
                                            <div class="deposit-info__input">
                                                <p class="text"><span class="gateway-limit">@lang('0.00')</span>
                                                </p>
                                            </div>
                                        </div>
                                        <div class="deposit-info gateway-details @if ($hasCod) d-none @endif">
                                            <div class="deposit-info__title">
                                                <p class="text has-icon">@lang('Processing Charge')
                                                    <span data-bs-toggle="tooltip" title="@lang('Processing charge for payment gateways')" class="proccessing-fee-info"><i class="las la-info-circle"></i> </span>
                                                </p>
                                            </div>
                                            <div class="deposit-info__input">
                                                <p class="text"><span class="processing-fee">@lang('0.00')</span>
                                                    {{ __(gs('cur_text')) }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="deposit-info total-amount pt-3">
                                            <div class="deposit-info__title">
                                                <p class="text">@lang('Total')</p>
                                            </div>
                                            <div class="deposit-info__input">
                                                <p class="text"><span class="final-amount">@lang('0.00')</span>
                                                    {{ __(gs('cur_text')) }}</p>
                                            </div>
                                        </div>

                                        <div class="deposit-info gateway-conversion d-none total-amount pt-2">
                                            <div class="deposit-info__title">
                                                <p class="text">@lang('Conversion')
                                                </p>
                                            </div>
                                            <div class="deposit-info__input">
                                                <p class="text"></p>
                                            </div>
                                        </div>
                                        <div class="deposit-info conversion-currency d-none total-amount pt-2">
                                            <div class="deposit-info__title">
                                                <p class="text">
                                                    @lang('In') <span class="gateway-currency"></span>
                                                </p>
                                            </div>
                                            <div class="deposit-info__input">
                                                <p class="text">
                                                    <span class="in-currency"></span>
                                                </p>

                                            </div>
                                        </div>
                                        <div class="d-none crypto-message mb-3">
                                            @lang('Conversion with') <span class="gateway-currency"></span> @lang('and final value will Show on next step')
                                        </div>
                                        <button type="submit" class="btn btn--base w-100" disabled>
                                            @lang('Confirm')
                                        </button>
                                        <div class="info-text pt-3 @if ($hasCod) d-none @endif">
                                            <p class="text">@lang('Ensuring your payments grow safely through our secure payment process with world-class payment options.')</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('style')
    <style>
        .cod-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            background-color: hsl(var(--section-bg));
            transition: all 0.3s ease-in-out;
            cursor: pointer;
        }

        .cod-card:hover {
            background-color: hsl(var(--section-bg));
        }

        .cod-card h5 {
            margin: 0;
            font-size: 1rem;
            font-weight: 600;
            color: #1F2937;
        }

        .cod-icon {
            width: 32px;
            height: 32px;
            fill: hsl(var(--base));
            flex-shrink: 0;
        }

        .cod-card input.checkbox {
            width: 20px;
            height: 20px;
            accent-color: hsl(var(--base));
            margin-left: auto;
            border-radius: 4px;
        }

        @media (max-width: 480px) {
            .cod-card {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        .gateway-option-list.blurred {
            position: relative;
            /* Needed for the overlay positioning */
        }

        .gateway-option-list.blurred::before {
            content: '@lang("Cash on Delivery selected. Payment options unavailable.")';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.7);
            /* Semi-transparent white */
            backdrop-filter: blur(5px);
            /* Apply blur effect */
            z-index: 10;
            border-radius: 0.75rem;
            /* Match gateway-card border-radius if needed */
            display: flex;
            justify-content: center;
            align-items: center;
            color: #6B7280;
            /* Grey text for message */
            font-weight: 500;
            text-align: center;
            padding: 1rem;
            pointer-events: none;
            /* Prevent interaction with the overlay */
        }

        /* Style for disabled gateway options */
        .gateway-option-list.blurred .payment-item {
            opacity: 0.6;
            pointer-events: none;
        }

        .cursor-pointer {
            cursor: pointer;
        }
    </style>
@endpush

@pushOnce('script')
    <script>
        "use strict";
        (function($) {

            var amount = parseFloat($('.amount').val() || 0);
            var gateway, minAmount, maxAmount;

            // Function to toggle gateway input interactivity
            function toggleGatewayInputs(enable) {
                $('.gateway-input').prop('disabled', !enable);
                if (!enable) {
                    $('.gateway-option-list').addClass('blurred');
                    $('.gateway-option-list').css('position', 'relative');
                } else {
                    $('.gateway-option-list').removeClass('blurred');
                    $('.gateway-option-list').css('position', '');
                }
            }

            $('.amount').on('input', function(e) {
                amount = parseFloat($(this).val());
                if (!amount) {
                    amount = 0;
                }
                // Only recalculate if COD is not checked
                if (!$('#cod').is(':checked')) {
                    calculation();
                }
            });

            $('.gateway-input').on('change', function(e) {
                // If COD is checked, don't allow gateway selection
                if ($('#cod').is(':checked')) {
                    return false; // Prevent the change event from proceeding
                }
                gatewayChange();
            });

            function gatewayChange() {
                let gatewayElement = $('.gateway-input:checked');
                let methodCode = gatewayElement.val();

                gateway = gatewayElement.data('gateway');
                minAmount = gateway.min_amount; // Use raw values for comparison
                maxAmount = gateway.max_amount; // Use raw values for comparison

                let processingFeeInfo =
                    `${parseFloat(gateway.percent_charge).toFixed(2)}% with ${parseFloat(gateway.fixed_charge).toFixed(2)} {{ __(gs('cur_text')) }} charge for payment gateway processing fees`
                $(".proccessing-fee-info").attr("data-bs-original-title", processingFeeInfo);
                calculation();
            }

            // Handle COD checkbox change
            $('#cod').on('change', function() {
                const isChecked = $(this).is(':checked');

                if (isChecked) {
                    // Disable payment gateway selection
                    toggleGatewayInputs(false);
                    $('.gateway-details').addClass('d-none');
                    $('.info-text').addClass('d-none');
                    $('.final-amount').text(
                        "{{ showAmount($summary->payable) }}"); // Display the total payable amount for COD
                    $(".deposit-form button[type=submit]").removeAttr(
                        'disabled'); // Enable confirm button for COD
                } else {
                    // Enable payment gateway selection
                    toggleGatewayInputs(true);
                    $('.gateway-details').removeClass('d-none');
                    $('.info-text').removeClass('d-none');
                    // Trigger calculation for the selected gateway
                    $('.gateway-input:checked').trigger('change');
                }
            });


            // Initial state setup and event handling
            function initializePaymentOptions() {
                const codCheckbox = $('#cod');
                if (codCheckbox.is(':checked')) {
                    // If COD is checked on load
                    toggleGatewayInputs(false);
                    $('.gateway-details').addClass('d-none');
                    $('.info-text').addClass('d-none');
                    $('.final-amount').text("{{ showAmount($summary->payable) }}");
                    $(".deposit-form button[type=submit]").removeAttr('disabled');
                } else {
                    // If COD is not checked on load
                    toggleGatewayInputs(true);
                    $('.gateway-details').removeClass('d-none');
                    $('.info-text').removeClass('d-none');
                    // If a gateway is already selected (e.g., from old input)
                    if ($('.gateway-input:checked').length > 0) {
                        $('.gateway-input:checked').trigger('change');
                    } else {
                        // If no gateway is selected, default to the first one and calculate
                        $('.gateway-input').first().prop('checked', true).trigger('change');
                    }
                }
            }

            initializePaymentOptions(); // Call on page load

            $(".more-gateway-option").on("click", function(e) {
                let paymentList = $(".gateway-option-list");
                paymentList.find(".gateway-option").removeClass("d-none");
                $(this).addClass('d-none');
                paymentList.animate({
                    scrollTop: (paymentList.height() - 60)
                }, 'slow');
            });

            function calculation() {
                // If COD is checked, do nothing further as it's handled by #cod event
                if ($('#cod').is(':checked')) {
                    return;
                }

                // If no gateway is selected, don't proceed with calculation
                if (!gateway) return;

                // Ensure gateway details are visible if COD is not checked
                $('.gateway-details').removeClass('d-none');
                $('.info-text').removeClass('d-none');

                // Use the raw min/max amounts for validation, display them formatted
                $(".gateway-limit").text(parseFloat(minAmount).toFixed(2) + " - " + parseFloat(maxAmount).toFixed(2));

                let percentCharge = 0;
                let fixedCharge = 0;
                let totalPercentCharge = 0;

                if (amount) {
                    percentCharge = parseFloat(gateway.percent_charge);
                    fixedCharge = parseFloat(gateway.fixed_charge);
                    totalPercentCharge = parseFloat(amount / 100 * percentCharge);
                }

                let totalCharge = parseFloat(totalPercentCharge + fixedCharge);
                let totalAmount = parseFloat((amount || 0) + totalPercentCharge + fixedCharge);

                $(".final-amount").text(totalAmount.toFixed(2));
                $(".processing-fee").text(totalCharge.toFixed(2));
                $("input[name=currency]").val(gateway.currency);
                $(".gateway-currency").text(gateway.currency);

                // Validate amount against min/max limits
                if (amount < Number(minAmount) || amount > Number(maxAmount)) {
                    $(".deposit-form button[type=submit]").attr('disabled', true);
                } else {
                    $(".deposit-form button[type=submit]").removeAttr('disabled');
                }

                // Conversion details
                if (gateway.currency != "{{ gs('cur_text') }}" && gateway.method.crypto != 1) {
                    $('.deposit-form').addClass('adjust-height');
                    $(".gateway-conversion, .conversion-currency").removeClass('d-none');
                    $(".gateway-conversion").find('.deposit-info__input .text').html(
                        `1 {{ __(gs('cur_text')) }} = <span class="rate">${parseFloat(gateway.rate).toFixed(2)}</span>  <span class="method_currency">${gateway.currency}</span>`
                    );
                    $('.in-currency').text(parseFloat(totalAmount * gateway.rate).toFixed(gateway.method.crypto == 1 ?
                        8 : 2));
                } else {
                    $(".gateway-conversion, .conversion-currency").addClass('d-none');
                    $('.deposit-form').removeClass('adjust-height');
                }

                // Crypto message
                if (gateway.method.crypto == 1) {
                    $('.crypto-message').removeClass('d-none');
                } else {
                    $('.crypto-message').addClass('d-none');
                }
            }

            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            })

        })
        (jQuery);
    </script>
@endPushOnce
