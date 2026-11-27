@extends('Template::layouts.master')
@section('content')
    <div class="order-track">
        <div class="track--card">
            <div class="card-headings">
                <h3 class="text-center card-title">@lang('Track Your Order')</h3>
                <p class="text-center card-desc">
                    @lang('To track your order please enter your Order ID in the box below and press the "Track" button.')
                </p>
            </div>

            <form class="order-track-form mt-3 mt-sm-4" id="orderTrackForm">
                <input type="text" name="order_number" class="form--control form-control"
                    placeholder="@lang('Enter Your Order ID')" value="{{ old('order_number', request()->order_number) }}"
                    autofocus required id="order_number">
                <button class="btn btn--base track-btn" type="submit">@lang('Track')</button>
            </form>

            <div class="order-track-wrapper d-flex flex-wrap justify-content-center mt-60" id="orderTrackWrapper">
                <div class="confirm-state order-track-item inactive pending-state">
                    <div class="thumb">
                        <i class="las la-check-square"></i>
                    </div>
                    <div class="content">
                        <h6 class="title">@lang('Pending')</h6>
                    </div>
                </div>

                <div class="order-track-item processing-state inactive">
                    <div class="thumb">
                        <i class="las la-sync-alt"></i>
                    </div>
                    <div class="content">
                        <h6 class="title">@lang('Processing')</h6>
                    </div>
                </div>

                <div class="order-track-item dispatched-state inactive">
                    <div class="thumb">
                        <i class="las la-truck-pickup"></i>
                    </div>
                    <div class="content">
                        <h6 class="title">@lang('Dispatched')</h6>
                    </div>
                </div>

                <div class="order-track-item delivered-state inactive">
                    <div class="thumb">
                        <i class="las la-map-signs"></i>
                    </div>
                    <div class="content">
                        <h6 class="title">@lang('Delivered')</h6>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-center mt-4">
                <div class="order-track-message cancelledState d-none text-center">
                    <i class="las la-times fs-2 text--danger"></i>
                    <h6 class="mt-2">@lang('Order Cancelled')</h6>
                </div>
                <div class="order-track-message returnedState d-none text-center">
                    <i class="las la-undo fs-2 text--warning"></i>
                    <h6 class="mt-2">@lang('Order Returned')</h6>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        'use strict';
        (function($) {
            $(document).on('submit', '#orderTrackForm', function(e) {
                e.preventDefault();

                const button = $(this).find('[type="submit"]');
                const orderNumber = $('#order_number').val().trim();

                if (!orderNumber) {
                    notify('error', "@lang('Please enter your Order ID')");
                    return;
                }

                const url = '{{ route('order.track', ':id') }}'.replace(':id', orderNumber);

                $('.alert').remove();
                $('.order-track-item').removeClass('active').addClass('inactive');
                $('.returnedState, .cancelledState').addClass('d-none');

                $.ajax({
                    url,
                    method: "GET",
                    beforeSend: function() {
                        button.html('<i class="fas fa-spinner fa-spin"></i>');
                        button.prop('disabled', true);
                    },
                    complete: function() {
                        button.html(`@lang('Track')`);
                        button.prop('disabled', false);
                    },
                    success: function(data) {
                        notify(data.status, data.message);

                        const response = data.data;
                        if (!response) {
                            return;
                        }

                        const status = Number(response.status);

                        if (status === {{ Status::ORDER_RETURNED }}) {
                            $('.returnedState').removeClass('d-none');
                            return;
                        }

                        if (status === {{ Status::ORDER_CANCELLED }}) {
                            $('.cancelledState').removeClass('d-none');
                            return;
                        }

                        let maxStep = -1;
                        if (status <= {{ Status::ORDER_PAID }}) {
                            maxStep = 0;
                        } else if (status === {{ Status::ORDER_PROCESSING }}) {
                            maxStep = 1;
                        } else if (status === {{ Status::ORDER_DISPATCHED }}) {
                            maxStep = 2;
                        } else if (status >= {{ Status::ORDER_DELIVERED }}) {
                            maxStep = 3;
                        }

                        const stepClasses = [
                            '.pending-state',
                            '.processing-state',
                            '.dispatched-state',
                            '.delivered-state'
                        ];

                        for (let i = 0; i <= maxStep; i++) {
                            $(stepClasses[i]).removeClass('inactive').addClass('active');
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
