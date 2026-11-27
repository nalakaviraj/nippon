@extends('Template::layouts.frontend')
@section('content')
    <section class="order-track my-120">
        <div class="large-container">
            <div class="row justify-content-center">
                <div class="col-xl-10">
                    <div class="card custom--card track--card">
                        <div class="card-body">
                            <div class="card-headings">
                                <h3 class="card-title">@lang('Track Your Order')</h3>
                                <p class="card-desc">@lang('To track your order please enter your Order ID in the box below and press the "Track" button.')</p>
                            </div>

                            <form class="order-track-form mt-3 mt-sm-4" id="orderTrackForm">
                                <input type="text" name="order_number" class="form-control form--control"
                                    placeholder="@lang('Enter Your Order ID')"
                                    value="{{ old('order_number', request()->order_number) }}" autofocus required>
                                <button class="btn btn--base track-btn" type="submit">@lang('Track')</button>
                            </form>

                            <div id="trackingStepsContainer">
                                <div class="row g-3 mt-3 mt-sm-4 mt-lg-4 justify-content-center defaultState">
                                    <div class="col-md-6 col-lg-3">
                                        <div class="order-track-step trackingStep pendingState">
                                            <div class="order-track-step__icon">
                                                <i class="las la-sync-alt"></i>
                                            </div>
                                            <div class="order-track-step__content">
                                                <h6 class="order-track-step__title">@lang('Pending')</h6>
                                                <p class="order-track-step__desc">@lang('Your order is now pending')</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3">
                                        <div class="order-track-step trackingStep processingState">
                                            <div class="order-track-step__icon">
                                                <i class="las la-sync-alt"></i>
                                            </div>
                                            <div class="order-track-step__content">
                                                <h6 class="order-track-step__title">@lang('On Processing')</h6>
                                                <p class="order-track-step__desc">@lang('Your order is being prepared')</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3">
                                        <div class="order-track-step trackingStep dispatchedState">
                                            <div class="order-track-step__icon">
                                                <i class="las la-truck-pickup"></i>
                                            </div>
                                            <div class="order-track-step__content">
                                                <h6 class="order-track-step__title">@lang('Dispatched')</h6>
                                                <p class="order-track-step__desc">@lang('Your order is on its way')</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-3">
                                        <div class="order-track-step trackingStep deliveredState">
                                            <div class="order-track-step__icon">
                                                <i class="las la-truck"></i>
                                            </div>
                                            <div class="order-track-step__content">
                                                <h6 class="order-track-step__title">@lang('Delivered')</h6>
                                                <small class="order-track-step__desc">@lang('Your order has arrived')</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row g-3 mt-3 mt-sm-4 mt-lg-4 justify-content-center">
                                    <div class="order-cancelled order-status cancelledState d-none">
                                        <i class="las la-times"></i>
                                        <h6 class="order-track-step__title">@lang('Order Cancelled')</h6>
                                        <small class="order-track-step__desc">@lang('Your order has been cancelled')</small>
                                    </div>

                                    <div class="order-returned order-status returnedState d-none">
                                        <i class="las la-undo"></i>
                                        <h5 class="order-track-step__title">@lang('Order Returned')</h5>
                                        <small class="order-track-step__desc">@lang('Your order has been returned.')</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('style')
    <style>
        .card.custom--card.track--card {
            padding: 30px;
        }

        @media screen and (max-width: 575px) {
            .card.custom--card.track--card {
                padding: 0px;
            }
        }

        .track--card .card-headings {
            text-align: center;
        }

        .track--card .card-title {
            margin-bottom: 8px;
        }

        .track--card .card-desc {
            font-size: 0.875rem;
            font-weight: 400;
            color: hsl(var(--black)/0.75);
            max-width: 530px;
            margin-inline: auto;
        }

        .track--card .card-body {
            padding: 64px 32px;
        }

        @media screen and (max-width: 991px) {
            .track--card .card-body {
                padding: 48px 32px;
            }
        }

        @media screen and (max-width: 767px) {
            .track--card .card-body {
                padding: 32px 24px;
            }
        }

        @media screen and (max-width: 575px) {
            .track--card .card-body {
                padding: 24px;
            }
        }

        .order-track-form {
            max-width: 600px;
            display: flex;
            align-items: center;
            gap: 16px;
            margin-inline: auto;
            /* border: 1px solid hsl(var(--black)/0.07); */
            border-radius: 12px;
            padding: 9px;
        }

        @media screen and (max-width: 991px) {
            .order-track-form {
                max-width: 100%;
            }
        }

        @media screen and (max-width: 575px) {
            .order-track-form {
                padding: 6px;
            }
        }

        .order-track-form:focus-within {
            border-color: hsl(var(--base));
        }

        .order-track-form .form--control {
            flex-grow: 1;
        }


        .order-track-form .btn {
            white-space: nowrap;
            padding: 15px 40px;
        }

        @media screen and (max-width: 575px) {
            .order-track-form .btn {
                padding: 11px 32px;
            }
        }

        @media screen and (max-width: 374px) {
            .order-track-form .btn {
                padding: 11px 24px;
            }
        }

        .order-track-step {
            height: 100%;
            padding: 20px 16px;
            text-align: center;
            display: flex;
            align-items: center;
            border: 1px solid hsl(var(--black)/0.07);
            border-radius: 12px;
            gap: 16px;
        }

        @media screen and (max-width: 575px) {
            .order-track-step {
                height: 100%;
                padding: 16px;
            }
        }

        .order-track-step__icon {
            --size: 48px;
            width: var(--size);
            height: var(--size);
            border-radius: 4px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: hsl(var(--base));
            background-color: hsl(var(--base)/0.1);
            font-size: calc(var(--size) * 0.6);
        }

        @media screen and (max-width: 575px) {
            .order-track-step__icon {
                --size: 40px;
            }
        }

        .order-track-step__content {
            flex-grow: 1;
            text-align: left;
        }

        .order-track-step__title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 7px;
        }

        @media screen and (max-width: 575px) {
            .order-track-step__title {
                font-size: 1.125rem
            }
        }

        .order-track-step__desc {
            font-size: 0.875rem;
            font-weight: 400;
        }

        .order-track-step.active {
            border-color: hsl(var(--base));
            background-color: hsl(var(--base)/0.05);
        }

        .order-track-step.active .order-track-step__icon {
            color: hsl(var(--white));
            background-color: hsl(var(--base));
        }

        .order-track-step.active .order-track-step__icon i::before {
            content: '\f00c';
        }

        .order-status {
            max-width: 400px;
            text-align: center;
        }

        .order-status i {
            font-size: 40px;
            width: 50px;
            height: 50px;
            border-radius: 8px;
            border: 1px solid hsl(var(--danger));
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 17px;
            color: hsl(var(--danger));
        }
    </style>
@endpush

@push('script')
    <script>
        'use strict';
        (function($) {
            $(document).on('submit', '#orderTrackForm', function(e) {
                e.preventDefault();

                const button = $(this).find('[type="submit"]');
                const orderNumber = $('input[name=order_number]').val();
                const url = '{{ route('order.track', ':id') }}'.replace(':id', orderNumber);

                $('.alert').remove();
                $('.trackingStep').removeClass('active');
                $('.defaultState').removeClass('d-none');
                $('.returnedState').addClass('d-none');
                $('.cancelledState').addClass('d-none');

                $.ajax({
                    url,
                    method: "GET",
                    beforeSend: function() {
                        button.html(
                            '<i class="fas fa-spinner fa-spin"></i>'); // Use Font Awesome spinner
                        button.prop('disabled', true); // Disable button during request
                    },
                    complete: function() {
                        button.html(`@lang('Track')`);
                        button.prop('disabled', false); // Re-enable button
                    },
                    success: function(data) {

                        notify(data.status, data.message);


                        const response = data.data;

                        if (!response) {
                            console.warn("No tracking data received.");
                            return;
                        }


                        // Ensure we have a container to add elements to
                        const trackingStepsContainer = $('#trackingStepsContainer');


                        // Activate the relevant states
                        // Using a mapping of status to class names for clarity
                        const statusMap = {
                            0: 'pendingState',
                            1: 'pendingState',
                            2: 'processingState',
                            3: 'dispatchedState',
                            4: 'deliveredState',
                            5: 'deliveredState',
                        };

                        if (response.status <= 5) {
                            for (let i = 0; i <= response.status; i++) {
                                let className = statusMap[i];
                                trackingStepsContainer.find(`.${className}`).addClass('active');
                            }
                        }

                        if (response.status == `{{ Status::ORDER_RETURNED }}`) {
                            trackingStepsContainer.find('.returnedState').removeClass('d-none');
                            trackingStepsContainer.find('.cancelledState').addClass('d-none');
                            trackingStepsContainer.find('.defaultState').addClass('d-none');
                        }

                        if (response.status == `{{ Status::ORDER_CANCELLED }}`) {
                            trackingStepsContainer.find('.cancelledState').removeClass('d-none');
                            trackingStepsContainer.find('.returnedState').addClass('d-none');
                            trackingStepsContainer.find('.defaultState').addClass('d-none');
                        }

                    },
                    error: function(xhr) {
                        let errorMessage = '@lang('An error occurred. Please try again.')';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        notify('error', errorMessage);
                    }
                });
            });
        })(jQuery);
    </script>
@endpush
