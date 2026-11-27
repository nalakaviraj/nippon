@php
    $applied = session('applied_coupon');
    $hasCoupon = !empty($applied);
    $payable = $cartSummary->payable ?? 0;
@endphp

<x-cart.basic.coupon-apply />

<ul class="checkout-information__list">
    <li>
        <span>@lang('Subtotal')</span> <span>{{ showAmount($cartSummary->subtotal) }}</span>
    </li>
    <li>
        <span>@lang('Total Items')</span> <span>{{ $cartSummary->total_items }}</span>
    </li>
    @if ($hasCoupon)
        <li>
            <span>@lang('Coupon Applied') <span class="fw-bold">{{ $applied['code'] }}</span></span> <span class="text--base">- {{ showAmount($applied['discount_amount']) }} <a href="javascript:void(0)" class="text--danger removeCouponBtn" title="@lang('Remove Coupon')"><i class="fas fa-times"></i></a></span>
        </li>
    @endif
</ul>
<div class="checkout-information__total">
    <span>@lang('Total')</span> <span>{{ showAmount($payable) }}</span>
</div>
<a href="{{ route('checkout') }}" class="btn--base btn w-100">@lang('Checkout')</a>

@pushOnce('script')
    <script>
        $(document).on('click', '.applyCouponButton', function() {

            const couponCode = $('.applyCouponInput').val();

            $.post("{{ route('apply_coupon') }}", {
                coupon_code: couponCode,
                _token: "{{ csrf_token() }}"
            }, function(data) {
                notify(data.status, data.message);

                const theCoupon = data.data.data;

                if (data.data.data?.summary_html) {
                    $('.cartSummarySection').html(data.data.data?.summary_html);
                }

                if (data.data.data?.summary?.discount) {
                    PubSub.publish('updateDiscount', {
                        discount: data.data.data?.summary.discount,
                        payable: data.data.data?.summary.payable
                    });
                }

                if (theCoupon.valid && theCoupon.discount_amount > 0) {
                    $('.apply-coupon-card').removeClass('d-none');
                    $('.apply-coupon-card .amount').html(showAmount(theCoupon.discount_amount));
                    $('.payable').html(showAmount(theCoupon.new_payable));
                }
            }).fail(function(xhr) {
                notify('error', xhr.responseJSON?.message || 'Something went wrong');
            });
        });


        $(document).on('click', '.removeCouponBtn', function() {
            $.ajax({
                method: 'POST',
                url: "{{ route('remove_coupon') }}",
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(response) {
                    notify(response.status, response.message);

                    if (response.data?.view) {
                        $('.cartSummarySection').html(response.data.view);
                    }
                    PubSub.publish('updateDiscount', {
                        discount: response.data?.summary.discount,
                        payable: response.data?.summary.payable
                    });
                }
            })
        });
    </script>
@endPushOnce
